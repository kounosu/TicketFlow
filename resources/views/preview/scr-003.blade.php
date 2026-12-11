@extends('layouts.preview')

@section('title', 'パスワード再設定')
@section('guest', 'true')

@section('content')
<section class="guest-card" aria-labelledby="reset-title">
  <div class="guest-brand"><span class="brand__mark" aria-hidden="true">TF</span>TicketFlow</div>
  <h1 id="reset-title">新しいパスワード</h1>
  <p class="guest-card__intro">12〜128文字で新しいパスワードを設定します。</p>
  <div class="preview-banner" role="note"><strong>静的プレビュー</strong><span>トークン・パスワードは空のプレースホルダーです。</span></div>
  <div id="form-errors" class="error-summary" role="alert" hidden>入力内容をご確認ください。</div>
  <div class="guest-form" role="form" aria-label="パスワード再設定の静的サンプル">
    <input type="hidden" name="_token" value="" disabled>
    <input id="reset-token" type="hidden" name="token" value="" disabled>
    <div class="field">
      <label class="required" for="reset-email">メールアドレス</label>
      <input id="reset-email" class="input" type="email" name="email" value="user@example.test" maxlength="254" readonly>
    </div>
    <div class="field">
      <label class="required" for="reset-password">新しいパスワード</label>
      <input id="reset-password" class="input" type="password" name="password" value="" minlength="12" maxlength="128" readonly>
    </div>
    <div class="field">
      <label class="required" for="reset-confirm">新しいパスワード（確認）</label>
      <input id="reset-confirm" class="input" type="password" name="password_confirmation" value="" minlength="12" maxlength="128" readonly>
    </div>
    <button id="reset-toggle" class="button button--ghost" type="button" aria-pressed="false" disabled>パスワードを表示</button>
    <button id="reset-submit" class="button" type="button" disabled>変更する</button>
  </div>
  <p class="guest-card__footer"><a id="reset-retry" href="/preview/SCR-002">再設定をやり直す</a></p>
</section>
@endsection
