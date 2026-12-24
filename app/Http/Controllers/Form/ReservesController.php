<?php

namespace App\Http\Controllers\Form;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Form\Forms\ReserveForm;
use App\Http\Requests\Form\OptionSelectRequest;
use App\Http\Requests\Form\EntryCarRequest;
use App\Http\Requests\Form\EntryDateRequest;
use App\Http\Requests\Form\EntryInfoRequest;
use App\Mail\DealCreatedThankyouMail;
use App\Mail\DealCreatedWebAdminMail;
use App\Models\Agency;
use App\Models\Airline;
use App\Models\ArrivalFlight;
use App\Models\Car;
use App\Models\CarColor;
use App\Models\CarMaker;
use App\Models\Deal;
use App\Models\Member;
use App\Services\LabelTagManager;
use App\Services\Form\ReserveService;
use App\Services\PriceTable;
use App\Services\Settings\SeasonPriceSettingService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Symfony\Component\Mailer\Exception\TransportException;

class ReservesController extends Controller
{
    /** ルート名の接頭辞（代理店用予約フォームでは agency.reserves） */
    protected string $routePrefix = 'form.reserves';
    /** 入力途中の予約を保存するセッションのキー（代理店用予約フォームでは別のキー） */
    protected string $sessionKey = 'reserve';

    /** 各画面で受け取る項目（これ以外の項目は送信されても無視する） */
    protected const ENTRY_DATE_FIELDS = ['agency_code', 'agency_id', 'load_date', 'load_time', 'unload_date_plan', 'unload_time_plan'];
    protected const ENTRY_INFO_FIELDS = ['name', 'kana', 'tel', 'zip', 'email', 'receipt_address', 'remarks'];
    protected const ENTRY_CAR_FIELDS = ['car_maker_id', 'car_id', 'car_color_id', 'car_number', 'airline_id', 'flight_no', 'arrive_date', 'num_members', 'unload_time_plan'];

    public function __construct()
    {
        // 画面（form/reserves/*）のリンク・送信先を、一般／代理店で切り替えるため共有
        View::share('routePrefix', $this->routePrefix);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }

    public function entryDate(Request $request)
    {
        $reserve = $this->getReserveForm();

        return view('form.reserves.entry_date', [
            'reserve' => $reserve,
        ]);
    }

    public function postEntryDate(EntryDateRequest $request)
    {
        $reserve = $this->getReserveForm();
        // この画面の入力項目だけを受け取る（料金・日数などは送信されても受け取らない）
        $reserve->fill($request->safe()->only(self::ENTRY_DATE_FIELDS));
        $this->afterFillEntryDate($reserve);

        if ($error = $this->applyPrices($reserve)) {
            return redirect()->back()->withInput()->with('failure', $error);
        }
        session()->put($this->sessionKey, $reserve);

        return redirect()->route($this->routePrefix . '.entry_info');
    }

    public function entryInfo(Request $request)
    {
        $reserve = $this->getReserveForm();

        return view('form.reserves.entry_info', [
            'reserve' => $reserve
        ]);
    }

    public function postEntryInfo(EntryInfoRequest $request)
    {
        $reserve = $this->getReserveForm();

        // この画面の入力項目だけを受け取る
        $reserve->fill($request->safe()->only(self::ENTRY_INFO_FIELDS));

        if($reserve->registerMember) {
            $reserve->fillMember();
        }

        session()->put($this->sessionKey, $reserve);
        return redirect()->route($this->routePrefix . '.entry_car');
    }

    public function entryCar()
    {
        $reserve = $this->getReserveForm();
        $carMakers = CarMaker::select('name', 'id')->orderBy('sort')->get();
        $cars = [];
        if(null != old('car_maker_id', $reserve->car_maker_id)) {
            $cars = Car::where('car_maker_id', old('car_maker_id', $reserve->car_maker_id))->where ('size_type', 0)->select('name', 'id')->orderBy('sort')->get();
        }
        $carColors = CarColor::select('name', 'id')->get();
        $airlines = Airline::select('name', 'id')->orderBy('japan_flg', 'desc')->orderBy('kana')->get();

        return view('form.reserves.entry_car', [
            'reserve' => $reserve,
            'carMakers' => $carMakers,
            'cars' => $cars,
            'carColors' => $carColors,
            'airlines' => $airlines,
        ]);
    }

    public function postEntryCar(EntryCarRequest $request)
    {
        $reserve = $this->getReserveForm();
        if($request->flight_no && $request->arrive_date) {
            $arrivalFlight = DB::table('arrival_flights')
                ->where('airline_id', $request->airline_id)
                ->where('flight_no', $request->flight_no)
                ->where('arrive_date', $request->arrive_date)
                ->first();
            $reserve->arr_flight_id = $arrivalFlight?->id;
        } else {
            $reserve->arr_flight_id = null;
        }

        // この画面の入力項目だけを受け取る
        $reserve->fill($request->safe()->only(self::ENTRY_CAR_FIELDS));
        // 到着便の到着日と出庫日が異なる場合にチェック
        $reserve->arrival_flg = ($reserve->unload_date_plan == $reserve->arrive_date)? false : true;

        // 到着時間と出庫予定時間についてはどうするか？今後確認
        // if($reserve->unload_time_plan) {
        // $reserve->unload_time_plan = date('H:i', strtotime('+3 hours', strtotime($reserve->unload_time_plan)));
        // }
        session()->put($this->sessionKey, $reserve);
        return redirect()->route($this->routePrefix . '.option_select');
    }

    public function optionSelect()
    {
        $reserve = $this->getReserveForm();

        return view('form.reserves.option_select', [
            'reserve' => $reserve,
        ]);
    }

    public function postOptionSelect(OptionSelectRequest $request)
    {
        $reserve = $this->getReserveForm();

        // この画面の入力項目（はい／いいえ）だけを受け取る
        $this->fillOptionSelect($reserve, $request);
        session()->put($this->sessionKey, $reserve);
        return redirect()->route($this->routePrefix . '.confirm');
    }

    public function confirm()
    {
        $reserve = $this->getReserveForm();
        // 表示する料金は、入庫日・出庫日から計算し直した値
        if ($error = $this->applyPrices($reserve)) {
            return redirect()->route($this->routePrefix . '.entry_date')->with('failure', $error);
        }
        session()->put($this->sessionKey, $reserve);
        $reserve->handleGoodsAndTotals();

        // LabelTagManager::attachTagDataToMember($reserve->member);
        $arrivalFlight = null;
        if($reserve->flight_no && $reserve->arrive_date) {
            $arrivalFlight = ArrivalFlight::with('airline','depAirport','arrAirport')
                ->where('airline_id', $reserve->airline_id)
                ->where('flight_no', $reserve->flight_no)
                ->where('arrive_date', $reserve->arrive_date)->first();
        }
        $carMaker = CarMaker::where('id', $reserve->car_maker_id)->first();
        $car = Car::where('id', $reserve->car_id)->first();
        $carColor = CarColor::where('id', $reserve->car_color_id)->first();
        $agency = Agency::find($reserve->agency_id);

        return view('form.reserves.confirm', [
            'reserve' => $reserve,
            'arrivalFlight' => $arrivalFlight,
            'airline' => $reserve->airline_id ? Airline::find($reserve->airline_id): null,
            'carMaker' => $carMaker,
            'car' => $car,
            'carColor' => $carColor,
            'agency' => $agency,
        ]);
    }


    protected function getReserveForm():ReserveForm
    {
        $reserve = session()->get($this->sessionKey);
        if(!$reserve) {
            $reserve = new ReserveForm();
            $member = Auth::guard('members')->user();
            $reserve->setMember($member);
            // 会員情報は登録・更新する
            $reserve->registerMember = true;
        } elseif (!$reserve->member && Auth::guard('members')->check()) {
            $member = Auth::guard('members')->user();
            $reserve->setMember($member);
        }
        return $reserve;
    }


    /**
     * 入庫日・出庫日（と代理店）から料金・日数・シーズン料金を計算して予約にセットする
     * 料金は画面から受け取らず、常にサーバー側で計算した値を使う
     * 問題があればエラーメッセージを返す
     */
    protected function applyPrices(ReserveForm $reserve): ?string
    {
        if (!$reserve->load_date || !$reserve->unload_date_plan) {
            return '入庫日・出庫日が設定されていません。お手数ですが、最初から入力してください。';
        }

        $table = PriceTable::getPriceTable($reserve->load_date, $reserve->unload_date_plan, [], $reserve->agency_id);
        if ($error = $this->validatePriceTable($reserve, $table)) {
            return $error;
        }
        // 代理店コード付きの場合は、代理店シーズン料金（全代理店共通）を使う
        $seasonPriceData = SeasonPriceSettingService::getSeasonPrice($reserve->load_date, $reserve->unload_date_plan, !empty($reserve->agency_id));
        $reserve->fill([
            'price' => $table->subTotal,
            'tax' => $table->tax,
            'num_days' => $table->numDays,
            'season_price' => $seasonPriceData['season_price'],
            'season_price_tax' => $seasonPriceData['season_price_tax'],
        ]);
        return null;
    }

    /**
     * オプション選択（はい／いいえ）を受け取る
     */
    protected function fillOptionSelect(ReserveForm $reserve, Request $request): void
    {
        $reserve->insurance = $request->boolean('insurance');
        $reserve->carwash = $request->boolean('carwash');
        $reserve->newsletter = $request->boolean('newsletter');
    }

    /**
     * 入庫日・出庫日の入力内容をセットした後の処理（代理店用予約フォームで上書き）
     */
    protected function afterFillEntryDate(ReserveForm $reserve): void
    {
    }

    /**
     * 料金表の確認。問題があればエラーメッセージを返す（代理店用予約フォームで上書き）
     */
    protected function validatePriceTable(ReserveForm $reserve, PriceTable $table): ?string
    {
        return null;
    }

    /**
     * 予約登録の直前の処理
     * 一般のフォームでは代理店用の項目を必ず無効にする（入力値で書き換えられないように）
     */
    protected function prepareReserveForStore(ReserveForm $reserve): void
    {
        $reserve->agency_form = false;
        $reserve->mileage_no = null;
        $reserve->mileage_name_roman = null;
        $reserve->mileage_memo = null;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store()
    {
        $reserve = $this->getReserveForm();
        $code = (string) $reserve->reserve_code;

        // 二重送信対策：同じ予約コードの予約が登録済みなら、登録せず完了画面へ
        if ($code !== '' && Deal::withTrashed()->where('reserve_code', $code)->exists()) {
            session()->forget($this->sessionKey);
            return redirect(route($this->routePrefix . '.complete', ['code' => $code]));
        }

        // 二重送信対策：同じ予約コードの登録処理は同時に1つだけ実行する
        // 後から来たリクエストは、先のリクエストの処理完了を最大30秒待つ
        $lock = Cache::lock('form_reserve_store_' . $code, 60);
        try {
            $lock->block(30);
        } catch (LockTimeoutException $e) {
            Log::info('予約の二重送信を検知しました（ロック待ちタイムアウト）。reserve_code：' . $code);
            return redirect()->back()->with('failure', '予約を処理中です。しばらく経ってから予約状況をご確認ください。');
        }

        try {
            // ロック取得後に再確認（ロック待ちの間に先行リクエストが登録を完了していた場合）
            if (Deal::withTrashed()->where('reserve_code', $code)->exists()) {
                session()->forget($this->sessionKey);
                return redirect(route($this->routePrefix . '.complete', ['code' => $code]));
            }

            $this->prepareReserveForStore($reserve);
            // 登録する料金は、登録の直前に入庫日・出庫日から計算し直す
            if ($error = $this->applyPrices($reserve)) {
                return redirect()->route($this->routePrefix . '.entry_date')->with('failure', $error);
            }
            $reserve->handleGoodsAndTotals();
            $service = new ReserveService($reserve);
            try {
                DB::transaction(function () use($service){
                    $service->store();
                    // 現状SOCにデータを送る場合は、パスワード設定は行わない
                    // 事業所のメールアドレスに「管理者宛メール」を、取引のメールアドレスに「サンキューメール」を送信
                    Mail::to(myOffice()->email)->send(new DealCreatedWebAdminMail($service->deal));

                    Mail::to($service->deal->email)->send(new DealCreatedThankyouMail($service->deal));

                });

            } catch (TransportException $th) {
                Log::error('エラー内容：' . $th->getMessage());
                return redirect()->back()->with('failure', '予約完了メールの送信に失敗しました。正しいメールを入力してください。');
            } catch (\Throwable $th) {
                Log::error('エラー内容：' . $th->getMessage());
                return redirect()->back()->with('failure', '予約登録に失敗しました。予約をやり直してください。');
            }
        } finally {
            $lock->release();
        }

        session()->forget($this->sessionKey);

        // 予約完了ページで広告のCVデータを1回だけ送るための目印（次の1回の表示だけ有効）
        return redirect(route($this->routePrefix . '.complete', ['code' => (string) $service->deal->reserve_code]))
            ->with('gtm_reservation_complete', (string) $service->deal->reserve_code);
    }


    public function complete(Request $request)
    {
        Auth::guard('members')->logout();
        return view('form.reserves.complete', [
            'reserveCode' => $request->query('code'),
            'deal' => Deal::where('reserve_code', $request->query('code'))->first(),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
