@extends('layouts.preview')

@section('title', 'エラー')
@section('guest', 'true')

@section('content')
<section class="guest-card error-card" aria-labelledby="error-message">
  <div class="guest-brand"><span class="brand__mark" aria-hidden="true">TF</span>TicketFlow</div>
  <p id="error-code" class="error-code">403</p>
  <h1 id="error-message">この操作を行う権限がありません。</h1>
  <p>アクセス権限を確認してください。解決しない場合は管理者へお問い合わせください。</p>
  <div class="button-row"><a id="error-home" class="button" href="/preview/SCR-004">ダッシュボードへ</a><a id="error-back" class="button button--secondary" href="/preview/SCR-005">安全な前画面へ</a></div>
  <p id="error-reference" class="reference-id">問い合わせ用ID：TF-ERR-EXAMPLE</p>
  <p class="guest-card__footer">例外メッセージ、SQL、スタックトレース等の内部情報は表示しません。</p>
</section>
@endsection
