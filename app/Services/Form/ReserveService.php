<?php
namespace App\Services\Form;

use App\Enums\DealStatus;
use App\Enums\GeneralStatus;
use App\Enums\PaymentTiming;
use App\Enums\TransactionType;
use App\Http\Controllers\Form\Forms\ReserveForm;
use App\Models\Agency;
use App\Models\Deal;
use App\Models\Member;
use App\Models\MemberCar;
use App\Models\MemberType;
use Carbon\Carbon;
use ErrorException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReserveService
{
    /** @var ReserveForm */
    public $reserve;

    /** @var Deal */
    public $deal;

    /** @var Member */
    private $member;
    /** @var MemberCar */
    private $memberCar;


    function __construct(ReserveForm $reserve)
    {
        $this->reserve = $reserve;
        $memberExists = Member::where('email', $this->reserve->email)->exists();
        if($memberExists) { //会員情報更新
            $this->member = Member::where('email', $this->reserve->email)->first();
            $this->memberCar = MemberCar::with('car.carMaker')->where('member_id', $this->member->id)
                ->where('office_id', config('const.commons.form_office_id'))
                ->orderBy('default_flg', 'desc')
                ->orderBy('updated_at', 'desc')
                ->first();
        }
    }

    public function store()
    {
        $this->saveMember();
        $this->saveMemberCar();
        $this->createDeal();
    }


    protected function saveMember()
    {
        if(!$this->reserve->member) {
            throw new ErrorException("ウェブ予約では会員情報の登録は必須です。");
        }
        unset($this->reserve->member->tagMembers);

        if($this->member) { //会員情報更新
            return $this->member->fill([
                'name' => $this->reserve->name,
                'kana' => $this->reserve->kana,
                'zip' => $this->reserve->zip,
                'tel' => $this->reserve->tel,
                'email' => $this->reserve->email,
                'used_num' => 1 + $this->member->used_num,
            ] + $this->memberEnNameAttributes())->save();

        } else { // 新規作成
            $member = $this->reserve->member;
            // 前回の登録がロールバックされ、DBに存在しないIDを持っている場合は未保存状態に戻す
            if ($member->exists && !Member::whereKey($member->getKey())->exists()) {
                $member->exists = false;
                unset($member->id);
            }

            $member->fill([
                'office_id' => config('const.commons.form_office_id'),
                'status' => GeneralStatus::Enabled->value,
                // 'member_code' => ,  // fillMember()で設定済み
                'soc_member_id' => null,
                'soc_member_flg' => false,
                'member_type_id' => MemberType::MEMBER_TYPE_NEW,
                //     'name' => $this->reserve->name, // fillMember()で設定済み
                //     'kana' => $this->reserve->kana, // fillMember()で設定済み
                'en_name' => $this->reserveEnName(),
                //     'zip' => $this->reserve->zip, // fillMember()で設定済み
                'address1' => null,
                'address2' => null,
                //     'tel' => $this->reserve->tel, // fillMember()で設定済み
                //     'email' => $this->reserve->email, // fillMember()で設定済み
                'line_id' => null,
                'line_account' => null,
                'line_email' => null,
                'image_url' => null,
                'password' => null,
                'remember_token' => null,
                'used_num' => 1,
                'memo' => null,
                'created_by' => null,
                'updated_by' => null,
            ])->save();
            $this->member = $this->reserve->member;
        }
    }

    protected function saveMemberCar()
    {
        if($this->memberCar) {
            $this->memberCar->fill([
                'office_id' => config('const.commons.form_office_id'),
                'member_id' => $this->member->id,
                'car_id' => $this->reserve->car_id,
                'car_color_id' => $this->reserve->car_color_id,
                'number' => $this->reserve->car_number,
                'default_flg' => 1, // 予約で使用したものをデフォルトに設定
                'created_by' => null,
                'updated_by' => null,
            ])->save();

            // 予約で使用したもの以外をデフォルトから外す
            DB::table('member_cars')->where('member_id', $this->member->id)
                ->whereNot('id', $this->memberCar->id)
                ->where('office_id', config('const.commons.form_office_id'))
                ->update(['default_flg' => false]);

        } else {
            $this->memberCar = MemberCar::create([
                'office_id' => config('const.commons.form_office_id'),
                'member_id' => $this->member->id,
                'car_id' => $this->reserve->car_id,
                'car_color_id' => $this->reserve->car_color_id,
                'number' => $this->reserve->car_number,
                'default_flg' => 1, // 予約で使用したものをデフォルトに設定
                'created_by' => null,
                'updated_by' => null,
            ]);
        }
    }

    private function createDeal()
    {
        try {
            Log::channel('test')->debug('reserve', $this->reserve->toArray());
        } catch (\Throwable $e) {
            // ログ出力の失敗はDEBUGで記録し、処理は続行する
            Log::channel('test')->debug('reserveログ出力失敗：' . $e->getMessage());
        }

        $this->deal = Deal::create([
            'member_id' => $this->member->id,
            'office_id' => config('const.commons.form_office_id'),
            // 代理店用予約フォームの予約はその代理店、それ以外はこれまでどおり固定
            'agency_id' => ($this->reserve->agency_form && $this->reserve->agency_id) ? $this->reserve->agency_id : Agency::NARITA_PREMIUM_ID,
            'transaction_type' => TransactionType::PARKING->value,
            'payment_timing' => PaymentTiming::RECEPTION->value,
            'reservation_route' => null,
            'status' => DealStatus::NOT_LOADED->value,
            'reserve_code' => $this->reserve->reserve_code,
            'receipt_code' => null, // この時点では受付コードはない
            'reserve_date' => Carbon::now(),
            'load_date' => $this->reserve->load_date,
            'load_time' => $this->reserve->load_time,
            'visit_date_plan' => $this->reserve->load_date,
            'visit_time_plan' => $this->reserve->load_time,
            'unload_date_plan' => $this->reserve->unload_date_plan,
            'unload_time_plan' => $this->reserve->unload_time_plan,
            'overdue' => 0,
            'arrival_flg' => $this->reserve->arrival_flg,
            'num_days' => $this->reserve->num_days,
            'num_members' => $this->reserve->num_members ?? 1,
            'name' => $this->reserve->name,
            'kana' => $this->reserve->kana,
            'en_name' => $this->reserveEnName(),
            'mileage_no' => $this->reserve->agency_form ? ($this->reserve->mileage_no ?: null) : null,
            'zip' => $this->reserve->zip,
            'tel' => $this->reserve->tel,
            'email' => $this->reserve->email,
            'dsc_rate' => 0,
            'price' => $this->reserve->price,
            'tax' => $this->reserve->tax,
            'total_price' => $this->reserve->total_price,
            'total_tax' => $this->reserve->total_tax,
            'tax_free' => 0,
            'season_price' => $this->reserve->season_price,
            'season_price_tax' => $this->reserve->season_price_tax,
            'arr_flight_id' => $this->reserve->arr_flight_id,
            'flight_no' => $this->reserve->flight_no,
            'airline_id' => $this->reserve->airline_id,
            'member_car_id' => $this->memberCar->id,
            'receipt_address' => null,
            'reserve_memo' => $this->appendMileageMemo($this->setReserveMemoForOptionSelect($this->reserve->reserve_memo, $this->reserve->insurance, $this->reserve->carwash, $this->reserve->newsletter)),
            'reception_memo' => null,
            'remarks' => $this->reserve->remarks,
            'remind_mail_sent_flg' => 0,
            'sync_flg' => 0,
            'synced_at' => null,
            'created_by' => null,
            'updated_by' => null,

        ]);

        if(!empty($this->reserve->dealGoodData)) {
            throw new ErrorException('ウェブ予約ではオプション商品は選択できません。');
        }
    }



    /**
     * ローマ字表記のお名前（代理店用予約フォームで入力された場合のみ）
     */
    private function reserveEnName(): ?string
    {
        if (!$this->reserve->agency_form) {
            return null;
        }
        $enName = trim((string) $this->reserve->mileage_name_roman);
        return $enName !== '' ? $enName : null;
    }

    /**
     * 既存会員の更新：ローマ字表記のお名前が入力されたときだけ上書きする（空で消さない）
     */
    private function memberEnNameAttributes(): array
    {
        $enName = $this->reserveEnName();
        return $enName !== null ? ['en_name' => $enName] : [];
    }

    /**
     * 代理店用予約フォームで入力されたマイレージ番号を予約メモの末尾に追記（例：JAL:123456789）
     */
    public function appendMileageMemo(string $reserveMemo): string
    {
        if (!$this->reserve->agency_form || empty($this->reserve->mileage_memo)) {
            return $reserveMemo;
        }
        return trim($reserveMemo . ' ' . $this->reserve->mileage_memo);
    }

    public function setReserveMemoForOptionSelect(string|null $reserveMemo, bool $insurance, bool $carwash, bool $newsletter): string
    {
        $optionValues = ['H', 'W', 'メ希'];
        $parts = preg_split('/\s+/u', trim((string) $reserveMemo));
        $filteredParts = array_values(array_filter($parts, static fn ($part) => !in_array($part, $optionValues, true)));
        $reserveMemo = implode(' ', $filteredParts);

        $optionSelectData = [];
        if($insurance) {
            $optionSelectData[] = 'H';
        }
        if($carwash) {
            $optionSelectData[] = 'W';
        }
        if($newsletter) {
            $optionSelectData[] = 'メ希';
        }
        if(!empty($optionSelectData)) {
            $reserveMemo .= ' ' . implode(' ', $optionSelectData);
        }
        return trim($reserveMemo);
    }
}
