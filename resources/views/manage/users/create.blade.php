<!-- ユーザー新規登録 -->
@extends('layouts.manage.authenticated')

@section('content')
    <main class="l-wrap__main">
      <!-- パンくず -->
      <ul class="l-wrap__breadcrumb l-breadcrumb">
        <li class="l-breadcrumb__list">ユーザー新規登録</li>
      </ul>

      @include('include.messages.errors')
      @include('include.messages.success')

      <div class="l-container__inner">
        <div class="p-user-register">
          <p class="p-user-register__lead">管理画面にログインするユーザー（スタッフ）を登録します。<br>登録したユーザーID（メールアドレス）とパスワードを、ご本人にお伝えください。</p>
          <form action="{{ route('manage.users.store') }}" method="POST" class="p-user-register__form">
            @csrf
            <div class="p-user-register__row">
              <label for="name">担当者名</label>
              <input type="text" name="name" id="name" value="{{ old('name') }}" class="c-input__admin" maxlength="255" required>
            </div>
            <div class="p-user-register__row">
              <label for="email">ユーザーID（メールアドレス）</label>
              <input type="email" name="email" id="email" value="{{ old('email') }}" class="c-input__admin" maxlength="255" autocomplete="off" required>
            </div>
            <div class="p-user-register__row">
              <label for="password">パスワード</label>
              <input type="password" name="password" id="password" class="c-input__admin" autocomplete="new-password" required>
            </div>
            <div class="p-user-register__row">
              <label for="password_confirmation">パスワード（確認）</label>
              <input type="password" name="password_confirmation" id="password_confirmation" class="c-input__admin" autocomplete="new-password" required>
            </div>
            <p class="p-user-register__note">パスワードは8文字以上で、英字と数字を両方含めてください。<br>登録後、ご本人にヘッダーの歯車メニュー「パスワード変更」から変更してもらうことをおすすめします。</p>
            <input type="submit" value="登録する" class="c-button__submit">
          </form>
        </div>
      </div>
    </main>
@endsection

@push('css')
<style>
  .p-user-register { max-width: 560px; }
  .p-user-register__lead { margin-bottom: 24px; line-height: 1.7; }
  .p-user-register__row { margin-bottom: 20px; }
  .p-user-register__row label { display: block; margin-bottom: 6px; font-weight: 500; }
  .p-user-register__row .c-input__admin { width: 100%; }
  .p-user-register__note { font-size: 14px; color: #555; margin-bottom: 24px; line-height: 1.7; }
</style>
@endpush
