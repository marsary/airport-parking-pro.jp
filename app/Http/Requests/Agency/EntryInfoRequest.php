<?php

namespace App\Http\Requests\Agency;

use App\Http\Requests\Form\EntryInfoRequest as FormEntryInfoRequest;
use App\Models\Agency;

/**
 * 代理店用予約フォーム 受付入力（お客様情報）
 * 一般のフォームの項目に、マイレージ番号とローマ字表記のお名前（代理店の設定で表示する場合のみ）を加える
 */
class EntryInfoRequest extends FormEntryInfoRequest
{
    protected function prepareForValidation(): void
    {
        if (method_exists(parent::class, 'prepareForValidation')) {
            parent::prepareForValidation();
        }
        // 番号：全角を半角に揃えて、空白とハイフンを除く
        $mileageNo = mb_convert_kana((string) $this->input('mileage_no'), 'as');
        // ローマ字表記のお名前：全角を半角に揃えて大文字にし、空白を1つにまとめる
        $roman = mb_convert_kana((string) $this->input('mileage_name_roman'), 'as');
        $roman = strtoupper(trim(preg_replace('/\s+/u', ' ', $roman)));

        $this->merge([
            'mileage_no' => preg_replace('/[\s\-]/u', '', $mileageNo),
            'mileage_name_roman' => $roman,
        ]);
    }

    public function rules(): array
    {
        $rules = parent::rules();
        $agency = $this->formAgency();

        if ($agency && $agency->mileage_flg) {
            $rules['mileage_no'] = array_values(array_filter([
                'nullable',
                $agency->mileage_roman_flg ? 'required_with:mileage_name_roman' : null,
                function (string $attribute, $value, \Closure $fail) use ($agency) {
                    if ((string) $value !== '' && !$agency->isValidMileageNo((string) $value)) {
                        $fail($this->mileageFormatMessage($agency));
                    }
                },
            ]));
            if ($agency->mileage_roman_flg) {
                $rules['mileage_name_roman'] = [
                    'nullable',
                    'required_with:mileage_no',
                    'max:50',
                    'regex:' . Agency::MILEAGE_ROMAN_PATTERN,
                ];
            }
        }

        return $rules;
    }

    public function attributes(): array
    {
        $attributes = parent::attributes();
        $attributes['mileage_no'] = $this->formAgency()?->mileageShortName() ?? 'マイレージ番号';
        $attributes['mileage_name_roman'] = 'ローマ字表記のお名前';
        return $attributes;
    }

    public function messages(): array
    {
        $messages = parent::messages();
        $mileageName = $this->formAgency()?->mileageShortName() ?? 'マイレージ番号';
        $messages['mileage_no.required_with'] = 'ローマ字表記のお名前を入力した場合は、' . $mileageName . 'も入力してください。';
        $messages['mileage_name_roman.required_with'] = $mileageName . 'を入力した場合は、ローマ字表記のお名前も入力してください。';
        $messages['mileage_name_roman.regex'] = 'ローマ字表記のお名前は、姓と名の間にスペースを入れて、ローマ字で入力してください。（例：KUKOU TARO）';
        $messages['mileage_name_roman.max'] = 'ローマ字表記のお名前は:max文字以内で入力してください。';
        return $messages;
    }

    private function mileageFormatMessage(Agency $agency): string
    {
        $name = $agency->mileageShortName();
        $digits = $agency->mileageDigitList();
        if ($digits) {
            return $name . 'は' . implode('桁または', $digits) . '桁の半角数字で入力してください。';
        }
        if ($agency->mileage_maxlen) {
            return $name . 'は' . $agency->mileage_maxlen . '桁以内の半角英数字で入力してください。';
        }
        return $name . 'は半角英数字で入力してください。';
    }

    private function formAgency(): ?Agency
    {
        $agencyId = session('agency_reserve')?->agency_id;
        return $agencyId ? Agency::find($agencyId) : null;
    }
}
