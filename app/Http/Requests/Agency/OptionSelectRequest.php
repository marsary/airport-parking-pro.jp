<?php

namespace App\Http\Requests\Agency;

use App\Http\Requests\Form\OptionSelectRequest as FormOptionSelectRequest;
use App\Models\Agency;

/**
 * 代理店用予約フォーム オプション選択
 * 一般のフォームの項目に、マイレージ番号（代理店の設定で表示する場合のみ）を加える
 */
class OptionSelectRequest extends FormOptionSelectRequest
{
    protected function prepareForValidation(): void
    {
        if (method_exists(parent::class, 'prepareForValidation')) {
            parent::prepareForValidation();
        }
        // 全角数字・空白を半角に揃えて、空白とハイフンを除く
        $mileageNo = mb_convert_kana((string) $this->input('mileage_no'), 'as');
        $this->merge(['mileage_no' => preg_replace('/[\s\-]/u', '', $mileageNo)]);
    }

    public function rules(): array
    {
        $rules = parent::rules();
        $agency = $this->formAgency();

        if ($agency && $agency->mileage_flg) {
            $rules['mileage_no'] = array_filter([
                'nullable',
                'regex:/^[A-Za-z0-9]+$/',
                $agency->mileage_maxlen ? 'max:' . $agency->mileage_maxlen : null,
            ]);
        }

        return $rules;
    }

    public function attributes(): array
    {
        $attributes = method_exists(parent::class, 'attributes') ? parent::attributes() : [];
        $attributes['mileage_no'] = $this->formAgency()?->mileage_name ?? 'マイレージ番号';
        return $attributes;
    }

    public function messages(): array
    {
        $messages = method_exists(parent::class, 'messages') ? parent::messages() : [];
        $messages['mileage_no.regex'] = ':attributeは半角英数字で入力してください。';
        $messages['mileage_no.max'] = ':attributeは:max桁以内で入力してください。';
        return $messages;
    }

    private function formAgency(): ?Agency
    {
        $agencyId = session('agency_reserve')?->agency_id;
        return $agencyId ? Agency::find($agencyId) : null;
    }
}
