<?php

namespace App\Http\Requests\Form;

use App\Rules\FlightNoDateRule;
use Illuminate\Foundation\Http\FormRequest;

class EntryCarRequest extends FormRequest
{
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
        return [
            'car_maker_id' => 'nullable',
            'car_id' => 'nullable|exists:cars,id',
            'car_color_id' => 'nullable|exists:car_colors,id',
            'car_number' => 'nullable|numeric|digits_between:1,4',
            'airline_id' => 'required_with:flight_no|nullable',
            'flight_no' => ['nullable', 'regex:/^[0-9]{1,4}$/'], // ['nullable', new FlightNoDateRule],
            'arrive_date' => 'nullable|date',
            'num_members' => 'nullable|numeric',
            'unload_time_plan' => 'nullable|date_format:H:i',
        ];
    }


    /**
     * ナンバー・到着便名：全角数字を半角に揃え、前後の空白を除く
     */
    protected function prepareForValidation(): void
    {
        $merge = [];
        foreach (['car_number', 'flight_no'] as $key) {
            if ($this->has($key) && $this->input($key) !== null) {
                $merge[$key] = trim(mb_convert_kana((string) $this->input($key), 'ns'));
            }
        }
        $this->merge($merge);
    }

    public function messages(): array
    {
        return [
            'flight_no.regex' => '到着便名は1〜4桁の半角数字で入力してください。',
            'car_number.numeric' => 'ナンバーは1〜4桁の半角数字で入力してください。',
            'car_number.digits_between' => 'ナンバーは1〜4桁の半角数字で入力してください。',
        ];
    }

    public function attributes()
    {
        return [
            'car_maker_id' => 'メーカー',
            'car_id' => '車種',
            'car_color_id' => '色',
            'car_number' => 'ナンバー',
            'airline_id' => '到着便航空会社',
            'flight_no' => '到着便',
            'arrive_date' => '到着日',
            'num_members' => 'ご利用人数',
        ];
    }
}
