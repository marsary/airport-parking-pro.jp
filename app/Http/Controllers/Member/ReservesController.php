<?php

namespace App\Http\Controllers\Member;

use App\Exceptions\ResetLinkSentException;
use App\Http\Controllers\Auth\Traits\NewPassword;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Member\Forms\ReserveForm;
use App\Http\Requests\Member\EntryCarRequest;
use App\Http\Requests\Member\EntryDateRequest;
use App\Http\Requests\Member\EntryInfoRequest;
use App\Http\Requests\Member\OptionSelectRequest;
use App\Mail\DealCreatedAdminMail;
use App\Mail\DealCreatedThankyouMail;
use App\Models\Agency;
use App\Models\Airline;
use App\Models\ArrivalFlight;
use App\Models\Car;
use App\Models\CarColor;
use App\Models\CarMaker;
use App\Models\Coupon;
use App\Models\Deal;
use App\Models\Good;
use App\Models\GoodCategory;
use App\Models\Member;
use App\Services\LabelTagManager;
use App\Services\Member\ReserveService;
use App\Services\PriceTable;
use App\Services\Settings\SeasonPriceSettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Mailer\Exception\TransportException;

class ReservesController extends Controller
{
    /** 入力途中の予約を保存するセッションのキー（一般フォーム /form の 'reserve' と分ける） */
    private const SESSION_KEY = 'member_reserve';

    use NewPassword;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }

    public function entryDate(Request $request)
    {
        session()->forget(self::SESSION_KEY);
        // Auth::guard('members')->logout();
        // dd($request->input('register_user'));
        $reserve = $this->getReserveForm();
        if($request->has('register_user')) {
            $reserve->registerMember = true;
            session()->put(self::SESSION_KEY, $reserve);
        }

        return view('member.reserves.entry_date', [
            'reserve' => $reserve
        ]);
    }

    public function postEntryDate(EntryDateRequest $request)
    {
        $reserve = $this->getReserveForm();
        // この画面の入力項目だけを受け取る（料金・日数などは送信されても受け取らない）
        $reserve->fill($request->safe()->only(['agency_code', 'agency_id', 'load_date', 'load_time', 'unload_date_plan', 'unload_time_plan']));

        $this->applyPrices($reserve);
        session()->put(self::SESSION_KEY, $reserve);

        if(Auth::guard('web')->check()) {
            return redirect()->route('login');
        }
        return redirect()->route('reserves.entry_info');
    }

    public function entryInfo(Request $request)
    {
        // dd($request->input('register_user'));
        $reserve = $this->getReserveForm();
        if($request->has('register_user')) {
            $reserve->registerMember = true;
            session()->put(self::SESSION_KEY, $reserve);
        }

        return view('member.reserves.entry_info', [
            'reserve' => $reserve
        ]);
    }

    public function postEntryInfo(EntryInfoRequest $request)
    {
        $reserve = $this->getReserveForm();
        // この画面の入力項目だけを受け取る
        $reserve->fill($request->safe()->only(['name', 'kana', 'tel', 'zip', 'email', 'receipt_address', 'remarks']));
        // $member = $this->getMember($request);

        if(!Auth::guard('members')->check() && Member::where('email', $request->email)->exists()) {
            $validator = Validator::make($request->all(), []);
            $validator->errors()->add('email', 'そのEmailアドレスはすでに登録済みです。');
            return back()->withInput()->withErrors($validator);
        }

        if($reserve->registerMember) {
            $reserve->fillMember();
        }

        session()->put(self::SESSION_KEY, $reserve);
        return redirect()->route('reserves.entry_car');
    }

    public function entryCar()
    {
        $reserve = $this->getReserveForm();
        $carMakers = CarMaker::select('name', 'id')->get();
        $cars = [];
        if(null != old('car_maker_id', $reserve->car_maker_id)) {
            $cars = Car::where('car_maker_id', old('car_maker_id', $reserve->car_maker_id))->select('name', 'id')->get();
        }
        $carColors = CarColor::select('name', 'id')->get();
        $airlines = Airline::select('name', 'id')->get();

        return view('member.reserves.entry_car', [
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
        $reserve->fill($request->safe()->only(['car_maker_id', 'car_id', 'car_color_id', 'car_number', 'airline_id', 'flight_no', 'arrive_date', 'num_members']));
        // 到着便の到着日と出庫日が異なる場合にチェック
        $reserve->arrival_flg = ($reserve->unload_date_plan == $reserve->arrive_date)? false : true;
        $reserve->visit_date_plan = $reserve->unload_date_plan;

        session()->put(self::SESSION_KEY, $reserve);
        return redirect()->route('reserves.option_select');
    }

    public function optionSelect()
    {
        $reserve = $this->getReserveForm();

        $goodCategories = GoodCategory::with('goods')->get();
        $goods = Good::all();
        $goodsMap = getKeyMapCollection($goods);
        $coupons = Coupon::whereDate('start_date','<=', $reserve->load_date->toDateString())
            ->whereDate('end_date','>', $reserve->load_date->toDateString())
            ->get();
        $couponsMap = getKeyMapCollection($coupons);

        return view('member.reserves.option_select', [
            'reserve' => $reserve,
            'goodCategories' => $goodCategories,
            'goodsMap' => $goodsMap,
            'couponsMap' => $couponsMap,
        ]);
    }

    public function postOptionSelect(OptionSelectRequest $request)
    {
        $reserve = $this->getReserveForm();
        // この画面の入力項目（オプション商品・クーポン）だけを受け取る。金額は確認画面でマスタから計算する
        $reserve->fill([
            'good_ids' => $request->safe()->only(['good_ids'])['good_ids'] ?? [],
            'good_nums' => $request->safe()->only(['good_nums'])['good_nums'] ?? [],
            'modal_good_ids' => $request->safe()->only(['modal_good_ids'])['modal_good_ids'] ?? [],
            'modal_good_nums' => $request->safe()->only(['modal_good_nums'])['modal_good_nums'] ?? [],
            'coupon_ids' => $request->safe()->only(['coupon_ids'])['coupon_ids'] ?? [],
        ]);
        session()->put(self::SESSION_KEY, $reserve);
        return redirect()->route('reserves.confirm');
    }

    public function confirm()
    {
        $reserve = $this->getReserveForm();
        // 表示する料金は、入庫日・出庫日から計算し直した値
        if (!$this->applyPrices($reserve)) {
            return redirect()->route('reserves.entry_date')->with('failure', '入庫日・出庫日が設定されていません。お手数ですが、最初から入力してください。');
        }
        session()->put(self::SESSION_KEY, $reserve);
        $reserve->handleGoodsAndTotals();

        LabelTagManager::attachTagDataToMember($reserve->member);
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

        return view('member.reserves.confirm', [
            'reserve' => $reserve,
            'arrivalFlight' => $arrivalFlight,
            'carMaker' => $carMaker,
            'car' => $car,
            'carColor' => $carColor,
            'agency' => $agency,
        ]);
    }


    /**
     * 入庫日・出庫日（と代理店）から料金・日数を計算して予約にセットする
     * 料金は画面から受け取らず、常にサーバー側で計算した値を使う
     */
    private function applyPrices(ReserveForm $reserve): bool
    {
        if (!$reserve->load_date || !$reserve->unload_date_plan) {
            return false;
        }
        $table = PriceTable::getPriceTable($reserve->load_date, $reserve->unload_date_plan, [], $reserve->agency_id);
        // シーズン料金（一般フォームと同じ。代理店コード付きの場合は代理店シーズン料金）
        $seasonPriceData = SeasonPriceSettingService::getSeasonPrice($reserve->load_date, $reserve->unload_date_plan, !empty($reserve->agency_id));
        $reserve->fill([
            'price' => $table->subTotal,
            'tax' => $table->tax,
            'num_days' => $table->numDays,
            'season_price' => $seasonPriceData['season_price'],
            'season_price_tax' => $seasonPriceData['season_price_tax'],
        ]);
        return true;
    }

    private function getReserveForm():ReserveForm
    {
        $reserve = session()->get(self::SESSION_KEY);
        if(!$reserve) {
            $reserve = new ReserveForm();
            $member = Auth::guard('members')->user();
            $reserve->setMember($member);
        } elseif (!$reserve->member && Auth::guard('members')->check()) {
            $member = Auth::guard('members')->user();
            $reserve->setMember($member);
        }
        return $reserve;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store()
    {
        $reserve = $this->getReserveForm();
        // 登録する料金は、登録の直前に入庫日・出庫日から計算し直す
        if (!$this->applyPrices($reserve)) {
            return redirect()->route('reserves.entry_date')->with('failure', '入庫日・出庫日が設定されていません。お手数ですが、最初から入力してください。');
        }
        $reserve->handleGoodsAndTotals();
        $service = new ReserveService($reserve);
        $status = null;
        try {
            DB::transaction(function () use($reserve, $service, &$status){
                $service->store();
                if($service->reserve->registerMember) { // 登録後にパスワード設定するメールを送信
                    $status = $this->sendPasswordResetLink($service->deal->email, 'members.complete');
                    if($status != Password::RESET_LINK_SENT) {
                        throw new ResetLinkSentException();
                    }
                }
                // 事業所のメールアドレスに「管理者宛メール」を、取引のメールアドレスに「サンキューメール」を送信
                Mail::to(myOffice()->email)->send(new DealCreatedAdminMail($service->deal));
                if(!$reserve->registerMember) {
                    Mail::to($service->deal->email)->send(new DealCreatedThankyouMail($service->deal));
                }
            });
        } catch (ResetLinkSentException $th) {
            Log::error('エラー内容：' . $th->getMessage());
            return redirect()->back()->with('failure', 'パスワード設定するメールの送信に失敗しました。正しいメールを入力してください。');
        } catch (TransportException $th) {
            Log::error('エラー内容：' . $th->getMessage());
            return redirect()->back()->with('failure', '予約完了メールの送信に失敗しました。正しいメールを入力してください。');
        }  catch (\Throwable $th) {
            Log::error('エラー内容：' . $th->getMessage());
            return redirect()->back()->with('failure', '予約登録に失敗しました。予約をやり直してください。');
        }
        //
        session()->forget(self::SESSION_KEY);

        return redirect(route('reserves.complete', ['code' => (string) $service->deal->reserve_code]));
    }



    public function complete(Request $request)
    {
        Auth::guard('members')->logout();
        return view('member.reserves.complete', [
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
