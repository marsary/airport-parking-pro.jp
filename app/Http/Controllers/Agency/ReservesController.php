<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Form\Forms\ReserveForm;
use App\Http\Controllers\Form\ReservesController as FormReservesController;
use App\Http\Requests\Agency\EntryInfoRequest;
use App\Http\Requests\Form\OptionSelectRequest;
use App\Models\Agency;
use App\Services\PriceTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\View;

/**
 * 代理店用予約フォーム
 * URL：/agency/reserves/entry_date?corp=代理店コード（agencies.code）
 *
 * 画面・入力項目・登録処理は一般の予約フォーム（/form/reserves）と同じものを使い、次の点だけ変える
 * - ヘッダーに代理店のロゴ・表示名と「〇〇 予約受付」を表示
 * - 駐車料金は代理店料金（agency_prices）、シーズン料金は代理店シーズン料金（全代理店共通）
 * - 備考欄を表示
 * - 代理店の設定で、受付入力（お客様情報）の画面にマイレージ番号・ローマ字表記のお名前の入力欄を表示
 *   番号は取引（deals.mileage_no）に、お名前は取引・会員の en_name に保存し、
 *   予約メモに「接頭辞:番号(ローマ字表記のお名前)」で書き込む（SOCへはオプションと同じ引継情報 trans_note で連携）
 * - 予約の代理店IDはその代理店（SOC連携の代理店IDも代理店マスタの設定値）
 */
class ReservesController extends FormReservesController
{
    protected string $routePrefix = 'agency.reserves';
    protected string $sessionKey = 'agency_reserve';

    /** 最後に開いた代理店コード（完了後や途中の画面から入力の最初に戻るときに使う） */
    private const SESSION_CORP = 'agency_reserve_corp';

    /**
     * 最後に開いた代理店コードを入れておくクッキー（セッション切れのあとも、どの代理店か分かるように）
     * セッションが切れたときは、このクッキーの代理店の最初の画面へ戻し、時間切れのメッセージを出す
     */
    public const COOKIE_CORP = 'agency_reserve_corp';
    /** クッキーの有効期間（分）：7日 */
    private const COOKIE_CORP_MINUTES = 60 * 24 * 7;
    /** セッション切れのメッセージ（一般の予約フォームと同じ） */
    public const SESSION_EXPIRED_MESSAGE = '一定時間操作がなかったため、画面の有効期限が切れました。お手数ですが、最初から入力してください。';

    private ?Agency $agency = null;

    public function entryDate(Request $request)
    {
        // URLの corp を優先。ない場合は、同じ代理店で入力中（戻るボタン・完了画面から戻る等）ならセッションの代理店
        $corp = trim((string) $request->query('corp', session(self::SESSION_CORP, '')));
        if ($corp === '') {
            return $this->invalidUrl('no_agency');
        }
        $agency = Agency::findForReserveForm($corp);
        if (!$agency) {
            return $this->invalidUrl('unknown_agency');
        }

        // 別の代理店のURLを開いた場合は、入力途中の内容を破棄して最初から
        $current = session()->get($this->sessionKey);
        if ($current && (int) $current->agency_id !== (int) $agency->id) {
            session()->forget($this->sessionKey);
        }
        session()->put(self::SESSION_CORP, $agency->code);
        Cookie::queue(self::COOKIE_CORP, $agency->code, self::COOKIE_CORP_MINUTES);

        $this->agency = $agency;
        View::share('formAgency', $agency);
        $reserve = $this->getReserveForm();
        session()->put($this->sessionKey, $reserve);

        return parent::entryDate($request);
    }

    public function postEntryDate(\App\Http\Requests\Form\EntryDateRequest $request)
    {
        if (!$this->resolveAgency()) {
            return $this->invalidUrl();
        }
        return parent::postEntryDate($request);
    }

    public function entryInfo(Request $request)
    {
        return $this->resolveAgency() ? parent::entryInfo($request) : $this->invalidUrl();
    }

    /**
     * 受付入力（お客様情報＋マイレージ番号・ローマ字表記のお名前）
     */
    public function postAgencyEntryInfo(EntryInfoRequest $request)
    {
        $agency = $this->resolveAgency();
        if (!$agency) {
            return $this->invalidUrl();
        }

        $response = parent::postEntryInfo($request);

        $reserve = $this->getReserveForm();
        $mileageNo = $agency->mileage_flg ? (string) $request->input('mileage_no', '') : '';
        $nameRoman = $agency->mileage_flg && $agency->mileage_roman_flg ? (string) $request->input('mileage_name_roman', '') : '';
        $reserve->mileage_no = $mileageNo !== '' ? $mileageNo : null;
        $reserve->mileage_name_roman = $nameRoman !== '' ? $nameRoman : null;
        $reserve->mileage_memo = $agency->buildMileageMemo($reserve->mileage_no, $reserve->mileage_name_roman);
        session()->put($this->sessionKey, $reserve);

        return $response;
    }

    public function entryCar()
    {
        return $this->resolveAgency() ? parent::entryCar() : $this->invalidUrl();
    }

    public function postEntryCar(\App\Http\Requests\Form\EntryCarRequest $request)
    {
        return $this->resolveAgency() ? parent::postEntryCar($request) : $this->invalidUrl();
    }

    public function optionSelect()
    {
        return $this->resolveAgency() ? parent::optionSelect() : $this->invalidUrl();
    }

    public function postOptionSelect(OptionSelectRequest $request)
    {
        return $this->resolveAgency() ? parent::postOptionSelect($request) : $this->invalidUrl();
    }

    public function confirm()
    {
        return $this->resolveAgency() ? parent::confirm() : $this->invalidUrl();
    }

    public function store()
    {
        return $this->resolveAgency() ? parent::store() : $this->invalidUrl();
    }

    public function complete(Request $request)
    {
        // 完了画面でもヘッダーに代理店を表示する
        $this->agency = Agency::findForReserveForm(session(self::SESSION_CORP, ''));
        if ($this->agency) {
            View::share('formAgency', $this->agency);
        }
        return parent::complete($request);
    }

    /**
     * 入力途中の予約に代理店を紐づける（一般の項目と同じ入力値で書き換えられないよう、毎回セットし直す）
     */
    protected function getReserveForm(): ReserveForm
    {
        $reserve = parent::getReserveForm();
        if ($this->agency) {
            $reserve->agency_form = true;
            $reserve->agency_id = $this->agency->id;
            $reserve->agency_code = $this->agency->code;
        }
        return $reserve;
    }

    protected function afterFillEntryDate(ReserveForm $reserve): void
    {
        // 入力値（agency_code など）で代理店が変わらないように戻す
        $reserve->agency_form = true;
        $reserve->agency_id = $this->agency->id;
        $reserve->agency_code = $this->agency->code;
    }

    /**
     * 代理店料金が設定されていない日がある場合は予約できない
     */
    protected function validatePriceTable(ReserveForm $reserve, PriceTable $table): ?string
    {
        foreach ($table->rows as $row) {
            if ($row->price === null) {
                return 'ご指定の期間（' . $row->date->format('Y/m/d') . ' など）は料金が設定されていないため、予約を受け付けできません。お手数ですが、日付を変更するか、お問い合わせください。';
            }
        }
        return null;
    }

    protected function prepareReserveForStore(ReserveForm $reserve): void
    {
        $reserve->agency_form = true;
        $reserve->agency_id = $this->agency->id;
        $reserve->agency_code = $this->agency->code;

        // マイレージは登録直前に番号・ローマ字表記のお名前から作り直す（途中の入力値で書き換えられないように）
        if (!$this->agency->mileage_roman_flg || !preg_match(Agency::MILEAGE_ROMAN_PATTERN, (string) $reserve->mileage_name_roman)) {
            $reserve->mileage_name_roman = null;
        }
        $reserve->mileage_memo = $this->agency->buildMileageMemo($reserve->mileage_no, $reserve->mileage_name_roman);
        if ($reserve->mileage_memo === null) {
            $reserve->mileage_no = null;
            $reserve->mileage_name_roman = null;
        }
    }

    /**
     * セッションの代理店コードから代理店を取得し、画面に共有する
     */
    private function resolveAgency(): ?Agency
    {
        if (!$this->agency) {
            $this->agency = Agency::findForReserveForm(session(self::SESSION_CORP, ''));
        }
        if (!$this->agency) {
            return null;
        }
        $reserve = session()->get($this->sessionKey);
        if ($reserve && (int) $reserve->agency_id !== (int) $this->agency->id) {
            return null;
        }
        View::share('formAgency', $this->agency);
        return $this->agency;
    }

    /**
     * 予約を受け付けられない場合のページ
     * - no_agency：代理店が指定されていない（URLに corp がない、時間切れでどの代理店か分からない）
     * - unknown_agency：指定された代理店がない、または予約フォームを「使用しない」になっている
     */
    private function invalidUrl(string $reason = 'no_agency')
    {
        // セッションが切れて代理店が分からなくなった場合は、クッキーの代理店の最初の画面へ戻す
        if ($reason === 'no_agency' && !session()->has(self::SESSION_CORP)) {
            $redirect = self::redirectToEntryDateAfterExpired(request());
            if ($redirect) {
                return $redirect;
            }
        }
        return response()->view('agency.reserves.invalid', ['reason' => $reason], 404);
    }

    /**
     * セッション切れのとき、クッキーに残っている代理店の最初の画面（?corp=代理店コード）へ戻す
     * クッキーがない・代理店が予約フォームを使わなくなった場合は null
     * （bootstrap/app.php の 419 PAGE EXPIRED の処理からも使う）
     */
    public static function redirectToEntryDateAfterExpired(Request $request): ?\Illuminate\Http\RedirectResponse
    {
        $corp = trim((string) $request->cookie(self::COOKIE_CORP, ''));
        if ($corp === '' || !Agency::findForReserveForm($corp)) {
            return null;
        }
        return redirect()->route('agency.reserves.entry_date', ['corp' => $corp])
            ->with('failure', self::SESSION_EXPIRED_MESSAGE);
    }
}
