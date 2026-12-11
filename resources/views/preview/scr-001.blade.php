@extends('layouts.preview')

@section('title', 'ログイン')
@section('guest', 'true')

@section('content')
<section class="guest-card" aria-labelledby="login-title">
  <div class="guest-brand"><span class="brand__mark" aria-hidden="true">TF</span>TicketFlow</div>
  <h1 id="login-title">ログイン</h1>
  <p class="guest-card__intro">問い合わせ・チケット管理システム</p>
  <div class="preview-banner" role="note"><strong>静的プレビュー</strong><span>認証処理は実装されていません。</span></div>
  <div id="form-errors" class="error-summary" role="alert" hidden>入力内容をご確認ください。</div>
  <div class="guest-form" role="form" aria-label="ログインフォームの静的サンプル">
    <input type="hidden" name="_token" value="" disabled>
    <div class="field">
      <label class="required" for="login-email">メールアドレス</label>
      <input id="login-email" class="input" type="email" name="email" value="staff@example.test" maxlength="254" autocomplete="username" readonly aria-describedby="login-email-error">
      <p id="login-email-error" class="field-error" data-error-for="email" hidden></p>
    </div>
    <div class="field">
      <label class="required" for="login-password">パスワード</label>
      <input id="login-password" class="input" type="password" name="password" value="" maxlength="128" autocomplete="current-password" readonly aria-describedby="login-password-error">
      <p id="login-password-error" class="field-error" data-error-for="password" hidden></p>
    </div>
    <button id="login-toggle" class="button button--ghost" type="button" aria-pressed="false" disabled>パスワードを表示</button>
    <button id="login-submit" class="button" type="button" disabled>ログイン</button>
  </div>
  <p class="guest-card__footer"><a id="forgot-link" href="/preview/SCR-002">パスワードを忘れた方</a></p>
</section>
@endsection
