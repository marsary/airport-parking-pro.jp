<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Agency extends Model
{
    use HasFactory, SoftDeletes;

    const NARITA_PREMIUM_ID = 1;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'office_id',
        'name',
        'code',
        'zip',
        'address1',
        'address2',
        'tel',
        'keyword',
        'branch',
        'department',
        'position',
        'person',
        'email',
        'payment_site',
        'payment_destination',
        'memo',
        'receipt_issue',
        'restriction_apply_flag',
        'price_tax_included_flg',
        'monthly_fixed_cost_flag',
        'monthly_fixed_cost',
        'incentive_flag',
        'incentive',
        'banner_comment_set',
        'title_set',
        'logo_image',
        'campaign_image',
        'margin_rate',
        // 代理店用予約フォーム
        'reserve_form_flg',
        'premier_flg',
        'reception_name',
        'mileage_flg',
        'mileage_name',
        'mileage_memo_prefix',
        'mileage_maxlen',
        'mileage_roman_flg',
        'mileage_note',
        'mileage_digits',
        'soc_ag_id1',
        'soc_ag_id2',
    ];

    /** 予約フォームのヘッダーに出す受付店舗名の初期値 */
    const DEFAULT_RECEPTION_NAME = 'サンパーキング成田店';
    /** プレミア扱いの代理店の受付店舗名 */
    const PREMIER_RECEPTION_NAME = 'サンパーキング プレミア';

    /**
     * 予約フォーム用の代理店を代理店コード（agencies.code）から取得
     * 予約フォームを「使用する」に設定した代理店のみ
     */
    public static function findForReserveForm(?string $code): ?self
    {
        $code = trim((string) $code);
        if ($code === '') {
            return null;
        }

        return self::where('office_id', config('const.commons.office_id'))
            ->where('code', $code)
            ->where('reserve_form_flg', 1)
            ->first();
    }

    /**
     * 満車の制約を受けるか（満車適用フラグ：1＝適用、0＝適用なし。未設定は適用として扱う）
     */
    /** マイレージ用のローマ字氏名（姓と名をスペースで区切った大文字の英字） */
    public const MILEAGE_ROMAN_PATTERN = '/^[A-Z]+(?: [A-Z]+)+$/';

    /**
     * マイレージ番号の桁数指定（例：「7,9」→ [7, 9]）。指定なしは空
     */
    public function mileageDigitList(): array
    {
        $digits = array_map('intval', preg_split('/[\s,、，]+/u', (string) $this->mileage_digits, -1, PREG_SPLIT_NO_EMPTY));
        return array_values(array_filter($digits, static fn ($d) => $d > 0));
    }

    /**
     * マイレージ番号が代理店の設定に合っているか
     */
    public function isValidMileageNo(?string $mileageNo): bool
    {
        $mileageNo = (string) $mileageNo;
        $digits = $this->mileageDigitList();
        if ($digits) {
            return preg_match('/^[0-9]+$/', $mileageNo) && in_array(strlen($mileageNo), $digits, true);
        }
        return preg_match('/^[A-Za-z0-9]+$/', $mileageNo)
            && (!$this->mileage_maxlen || strlen($mileageNo) <= $this->mileage_maxlen);
    }

    /**
     * 項目名から括弧書きの説明を除いたもの（エラーメッセージ用。例：JMBお得意様番号（7桁または9桁の半角数字）→ JMBお得意様番号）
     */
    public function mileageShortName(): string
    {
        $name = trim(preg_replace('/[（(][^（）()]*[）)]\s*$/u', '', (string) $this->mileage_name));
        return $name !== '' ? $name : 'マイレージ番号';
    }

    /**
     * 予約メモに書き込むマイレージの文字列を作る（SOCへはオプションと同じ引継情報 trans_note で連携）
     * 例：JAL:123456789、ローマ字表記のお名前ありは JAL:123456789(KUKOU TARO)
     * 番号がない・設定に合わない場合は null
     */
    public function buildMileageMemo(?string $mileageNo, ?string $nameRoman = null): ?string
    {
        if (!$this->mileage_flg || !$this->isValidMileageNo($mileageNo)) {
            return null;
        }
        $memo = $this->mileage_memo_prefix . ':' . $mileageNo;
        if ($this->mileage_roman_flg && preg_match(self::MILEAGE_ROMAN_PATTERN, (string) $nameRoman)) {
            $memo .= '(' . $nameRoman . ')';
        }
        return $memo;
    }

    /**
     * 項目名の括弧書きの説明（例：JMBお得意様番号（7桁または9桁の半角数字）→（7桁または9桁の半角数字））。なければ空
     */
    public function mileageNameNote(): string
    {
        return preg_match('/([（(][^（）()]*[）)])\s*$/u', (string) $this->mileage_name, $m) ? $m[1] : '';
    }

    /**
     * 代理店料金（agency_prices）を税込額で登録しているか
     * 税込の代理店は「税込の合計 → 税抜は切り捨て、消費税は税込−税抜」で計算する（SOCと同じ）
     */
    public static function pricesTaxIncluded($agencyId): bool
    {
        if (empty($agencyId)) {
            return false;
        }
        static $cache = [];
        if (!array_key_exists($agencyId, $cache)) {
            $cache[$agencyId] = (bool) self::whereKey($agencyId)->value('price_tax_included_flg');
        }
        return $cache[$agencyId];
    }

    /** 予約フォームのヘッダー（ロゴの横）に出す代理店名の1行あたりの文字数：上段・下段 */
    public const HEADER_NAME_LINE1_MAX = 17;
    public const HEADER_NAME_LINE2_MAX = 13;

    /**
     * 予約フォームのヘッダー（ロゴの横）に出す代理店名（agencies.name）を2行に分ける
     * 上段は最大17文字、下段は最大13文字。17文字を超える場合は17文字目の後で改行し、下段の13文字を超えた分は表示しない
     *
     * @return string[] 1〜2行（名前が空なら空の配列）
     */
    public function headerNameLines(): array
    {
        $name = trim((string) $this->name);
        if ($name === '') {
            return [];
        }
        $lines = [mb_substr($name, 0, self::HEADER_NAME_LINE1_MAX)];
        $rest = mb_substr($name, self::HEADER_NAME_LINE1_MAX);
        if ($rest !== '') {
            $lines[] = mb_substr($rest, 0, self::HEADER_NAME_LINE2_MAX);
        }
        return $lines;
    }

    public function appliesFullLimit(): bool
    {
        return $this->restriction_apply_flag === null || (int) $this->restriction_apply_flag === 1;
    }

    /**
     * 予約フォーム用の代理店で、満車の制約を受けない（満車適用なし）か
     */
    public static function ignoresFullLimitByCode(?string $code): bool
    {
        $agency = self::findForReserveForm($code);
        return $agency !== null && !$agency->appliesFullLimit();
    }

    /**
     * 予約フォームのヘッダーに出す代理店の表示名（タイトルの設定 → 社名＋支店名）
     */
    public function formDisplayName(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                if (!empty($attributes['title_set'])) {
                    return $attributes['title_set'];
                }
                return trim(($attributes['name'] ?? '') . ' ' . ($attributes['branch'] ?? ''));
            }
        );
    }

    /**
     * 予約フォームのヘッダーに出す受付店舗名
     * 受付店舗名の入力 → なければプレミア扱いなら「サンパーキング プレミア」、それ以外は「サンパーキング成田店」
     */
    public function formReceptionName(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                if (!empty($attributes['reception_name'])) {
                    return $attributes['reception_name'];
                }
                return !empty($attributes['premier_flg']) ? self::PREMIER_RECEPTION_NAME : self::DEFAULT_RECEPTION_NAME;
            }
        );
    }

    public function agencyPrices()
    {
        return $this->hasMany(AgencyPrice::class);
    }

    public function address(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                return $attributes['address1'] . $attributes['address2'];

            }
        );
    }

    /**
     * パスからURLを生成
     *
     * @return  \Illuminate\Database\Eloquent\Casts\Attribute
     */
    public function logoUrl(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                if($attributes['logo_image']) {
                    // APP_URL ではなく、今アクセスしているドメインのURLにする（別タブで開いても localhost にならないように）
                    return asset('uploads/' . ltrim($attributes['logo_image'], '/'));
                }
                return null;
            }
        );
    }

    /**
     * パスからURLを生成
     *
     * @return  \Illuminate\Database\Eloquent\Casts\Attribute
     */
    public function campaignImageUrl(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                if($attributes['campaign_image']) {
                    // APP_URL ではなく、今アクセスしているドメインのURLにする（別タブで開いても localhost にならないように）
                    return asset('uploads/' . ltrim($attributes['campaign_image'], '/'));
                }
                return null;
            }
        );
    }
}
