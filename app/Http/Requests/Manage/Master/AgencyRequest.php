<?php

namespace App\Http\Requests\Manage\Master;

use Illuminate\Foundation\Http\FormRequest;

class AgencyRequest extends FormRequest
{
    private $recordKey;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // 動的なレコードIDに基づいた入力データの取得
        $this->recordKey = "record_" . $this->route()->parameter('agency', 0);
        return [
            "{$this->recordKey}.name" => 'nullable|string|max:100', // 2026/12/27 予約フォームのヘッダーに名前を出さない代理店（ID 22・23）があるため空も可
            "{$this->recordKey}.code" => [
                // 予約フォームを使う場合はURL（?corp=コード）に使うため必須
                "required_if:{$this->recordKey}.reserve_form_flg,1",
                'nullable', 'string', 'max:100',
                // URLで使える文字のみ（英数字・ハイフン・アンダースコア）
                "regex:/^[A-Za-z0-9_\-]*$/",
                \Illuminate\Validation\Rule::unique('agencies', 'code')
                    ->ignore($this->route()->parameter('agency'))
                    ->whereNull('deleted_at'),
            ],
            "{$this->recordKey}.zip" => 'nullable|string|max:8',
            "{$this->recordKey}.address1" => 'nullable|string|max:100',
            "{$this->recordKey}.address2" => 'nullable|string|max:100',
            "{$this->recordKey}.tel" => 'nullable|string|max:16',
            "{$this->recordKey}.keyword" => 'nullable|string',
            "{$this->recordKey}.branch" => 'nullable|string|max:100',
            "{$this->recordKey}.department" => 'nullable|string|max:20',
            "{$this->recordKey}.position" => 'nullable|string|max:20',
            "{$this->recordKey}.person" => 'nullable|string|max:50',
            "{$this->recordKey}.email" => 'nullable|email|max:255',
            "{$this->recordKey}.payment_site" => 'nullable|string|max:100',
            "{$this->recordKey}.payment_destination" => 'nullable|string|max:100',
            "{$this->recordKey}.memo" => 'nullable|string',
            "{$this->recordKey}.restriction_apply_flag" => 'nullable|boolean',
            "{$this->recordKey}.price_tax_included_flg" => 'nullable|boolean',
            "{$this->recordKey}.monthly_fixed_cost_flag" => 'nullable|boolean',
            "{$this->recordKey}.monthly_fixed_cost" => 'nullable|int',
            "{$this->recordKey}.incentive_flag" => 'nullable|boolean',
            "{$this->recordKey}.incentive" => 'nullable|int',
            "{$this->recordKey}.banner_comment_set" => 'nullable|string|max:255',
            "{$this->recordKey}.title_set" => 'nullable|string|max:255',
            "{$this->recordKey}.logo_image" => 'nullable|image',
            "{$this->recordKey}.campaign_image" => 'nullable|image',
            // 代理店用予約フォーム
            "{$this->recordKey}.reserve_form_flg" => 'nullable|boolean',
            "{$this->recordKey}.premier_flg" => 'nullable|boolean',
            "{$this->recordKey}.reception_name" => 'nullable|string|max:100',
            "{$this->recordKey}.mileage_flg" => 'nullable|boolean',
            "{$this->recordKey}.mileage_name" => "nullable|required_if:{$this->recordKey}.mileage_flg,1|string|max:100",
            "{$this->recordKey}.mileage_memo_prefix" => "nullable|required_if:{$this->recordKey}.mileage_flg,1|string|max:20|regex:/^[A-Za-z0-9]+$/",
            "{$this->recordKey}.mileage_maxlen" => 'nullable|integer|min:1|max:50',
            "{$this->recordKey}.mileage_roman_flg" => 'nullable|boolean',
            "{$this->recordKey}.mileage_note" => 'nullable|string|max:255',
            "{$this->recordKey}.mileage_digits" => ['nullable', 'string', 'max:20', 'regex:/^\s*[0-9]{1,2}(\s*,\s*[0-9]{1,2})*\s*$/'],
            "{$this->recordKey}.soc_ag_id1" => 'nullable|integer|min:1',
            "{$this->recordKey}.soc_ag_id2" => 'nullable|integer|min:0',
        ];
    }

    public function attributes()
    {
        return [
            "{$this->recordKey}.name" => '名前',
            "{$this->recordKey}.code" => 'コード',
            "{$this->recordKey}.zip" => '郵便番号',
            "{$this->recordKey}.address1" => '住所１',
            "{$this->recordKey}.address2" => '住所２',
            "{$this->recordKey}.tel" => '電話番号',
            "{$this->recordKey}.keyword" => 'キーワード',
            "{$this->recordKey}.branch" => '支店名',
            "{$this->recordKey}.department" => '担当者部署',
            "{$this->recordKey}.position" => '担当者役職',
            "{$this->recordKey}.person" => '担当者氏名',
            "{$this->recordKey}.email" => '担当者メールアドレス',
            "{$this->recordKey}.payment_site" => '支払サイト',
            "{$this->recordKey}.payment_destination" => '振込先情報',
            "{$this->recordKey}.memo" => '社内共有メモ',
            "{$this->recordKey}.restriction_apply_flag" => '満車適用フラグ',
            "{$this->recordKey}.price_tax_included_flg" => '代理店料金の入力',
            "{$this->recordKey}.monthly_fixed_cost_flag" => '月額固定費用フラグ',
            "{$this->recordKey}.monthly_fixed_cost" => '月額固定費用',
            "{$this->recordKey}.incentive_flag" => 'インセンティブフラグ',
            "{$this->recordKey}.incentive" => 'インセンティブ',
            "{$this->recordKey}.banner_comment_set" => 'バナーコメントの設定',
            "{$this->recordKey}.title_set" => 'タイトルの設定',
            "{$this->recordKey}.logo_image" => 'ロゴ画像',
            "{$this->recordKey}.campaign_image" => 'キャンペーン画像',
            "{$this->recordKey}.reserve_form_flg" => '代理店用予約フォーム',
            "{$this->recordKey}.premier_flg" => '受付事業所',
            "{$this->recordKey}.reception_name" => '受付店舗名',
            "{$this->recordKey}.mileage_flg" => 'マイレージ入力',
            "{$this->recordKey}.mileage_name" => 'マイレージ項目名',
            "{$this->recordKey}.mileage_memo_prefix" => '予約メモの接頭辞',
            "{$this->recordKey}.mileage_maxlen" => 'マイレージ番号の最大桁数',
            "{$this->recordKey}.mileage_roman_flg" => 'ローマ字氏名の入力',
            "{$this->recordKey}.mileage_note" => 'マイレージ入力の注意書き',
            "{$this->recordKey}.mileage_digits" => 'マイレージ番号の桁数',
            "{$this->recordKey}.soc_ag_id1" => 'SOC用代理店ID（メイン）',
            "{$this->recordKey}.soc_ag_id2" => 'SOC用代理店ID（枝番）',
        ];
    }

    public function messages()
    {
        return [
            "{$this->recordKey}.code.required_if" => '予約フォームを使用する場合は、代理店コードを入力してください（予約フォームのURLに使います）。',
            "{$this->recordKey}.code.regex" => '代理店コードは半角英数字・ハイフン・アンダースコアで入力してください（予約フォームのURLに使います）。',
            "{$this->recordKey}.code.unique" => 'この代理店コードはすでにほかの代理店で使われています。',
            "{$this->recordKey}.mileage_name.required_if" => 'マイレージ入力を表示する場合は、マイレージ項目名を入力してください。',
            "{$this->recordKey}.mileage_memo_prefix.required_if" => 'マイレージ入力を表示する場合は、予約メモの接頭辞を入力してください。',
            "{$this->recordKey}.mileage_memo_prefix.regex" => '予約メモの接頭辞は半角英数字で入力してください。',
            "{$this->recordKey}.mileage_digits.regex" => 'マイレージ番号の桁数は、半角数字をカンマ区切りで入力してください。（例：7,9）',
        ];
    }
}
