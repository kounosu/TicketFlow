@extends('layouts.preview')

@section('title', 'パスワード再設定申請')
@section('guest', 'true')

@section('content')
<section class="guest-card" aria-labelledby="reset-request-title">
  <div class="guest-brand"><span class="brand__mark" aria-hidden="true">TF</span>TicketFlow</div>
  <h1 id="reset-request-title">パスワード再設定</h1>
  <p class="guest-card__intro">登録済みのメールアドレスへ再設定用リンクを送信します。</p>
  <div class="preview-banner" role="note"><strong>静的プレビュー</strong><span>メールは送信されません。</span></div>
  <div id="form-errors" class="error-summary" role="alert" hidden>入力内容をご確認ください。</div>
  <div class="guest-form" role="form" aria-label="パスワード再設定申請の静的サンプル">
    <input type="hidden" name="_token" value="" disabled>
    <div class="field">
      <label class="required" for="reset-request-email">メールアドレス</label>
      <input id="reset-request-email" class="input" type="email" name="email" value="user@example.test" maxlength="254" autocomplete="email" readonly>
    </div>
    <button id="reset-request-submit" class="button" type="button" disabled>再設定リンクを送信</button>
  </div>
  <p id="reset-request-result" class="alert alert--info" role="status" aria-live="polite">該当するアカウントがある場合、再設定メールを送信します。</p>
  <p class="guest-card__footer"><a id="reset-request-back" href="/preview/SCR-001">ログインへ戻る</a></p>
</section>
@endsection
