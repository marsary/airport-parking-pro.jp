<?php

namespace App\Http\Controllers\Manage;

use App\Enums\GeneralStatus;
use App\Http\Requests\Manage\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

/**
 * 管理画面 ユーザー（スタッフ）新規登録
 */
class UsersController extends Controller
{
    /** 既存ユーザーと同じ権限値（現状、権限による制御はなく全員この値） */
    private const DEFAULT_ROLE = 10;

    public function create(): View
    {
        return view('manage.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $loginUser = $request->user('web');

        $user = new User();
        $user->forceFill([
            'office_id' => $loginUser->office_id,
            'status' => GeneralStatus::Enabled->value,
            'role' => self::DEFAULT_ROLE,
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'created_by' => $loginUser->id,
            'updated_by' => $loginUser->id,
        ])->save();

        Log::info('管理画面ユーザー新規登録', ['user_id' => $user->id, 'created_by' => $loginUser->id]);

        return redirect()->route('manage.users.create')
            ->with('success', "{$user->name} さんを登録しました。ユーザーID「{$user->email}」と設定したパスワードでログインできます。");
    }
}
