<?php

namespace App\Http\Requests\Manage;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * 管理画面 ユーザー（スタッフ）新規登録
 */
class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('web') !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            // 削除済みユーザーも含めて重複不可（DBのユニーク制約に合わせる）
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => '担当者名',
            'email' => 'ユーザーID（メールアドレス）',
            'password' => 'パスワード',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'このユーザーID（メールアドレス）はすでに登録されています。',
            'password.confirmed' => 'パスワードと確認用パスワードが一致しません。',
        ];
    }
}
