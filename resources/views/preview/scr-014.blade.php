@extends('layouts.preview')

@section('title', 'ユーザー登録')

@section('content')
<header class="page-header"><div><h1>ユーザー登録</h1><p>管理者が新しい有効アカウントを登録します。</p></div><a id="new-user-back" class="button button--ghost" href="/preview/SCR-013">一覧へ戻る</a></header>
<div id="form-errors" class="error-summary" role="alert" hidden>入力内容をご確認ください。</div>
<section class="panel" aria-labelledby="new-user-title"><div class="panel__header"><h2 id="new-user-title">アカウント情報</h2><span class="muted">管理者向け静的表示</span></div><div class="panel__body" role="form" aria-label="ユーザー登録フォームの静的サンプル"><input type="hidden" name="_token" value="" disabled><div class="form-grid">
  <div class="field field--6"><label class="required" for="new-user-name">氏名</label><input id="new-user-name" class="input" type="text" name="name" value="" maxlength="100" placeholder="例：田中 次郎" readonly></div>
  <div class="field field--6"><label class="required" for="new-user-email">メールアドレス</label><input id="new-user-email" class="input" type="email" name="email" value="" maxlength="254" placeholder="user@example.test" readonly></div>
  <div class="field field--6"><label class="required" for="new-user-role">ロール</label><select id="new-user-role" class="select" name="role_id" disabled><option selected>一般ユーザー</option><option>対応担当者</option><option>管理者</option></select></div>
  <div class="field field--6"><span class="field-label">有効状態</span><p id="new-user-active"><x-preview.status tone="green">有効</x-preview.status> <span class="muted">登録時は有効固定</span></p></div>
  <div class="field field--6"><label class="required" for="new-user-password">初期パスワード</label><input id="new-user-password" class="input" type="password" name="password" value="" minlength="12" maxlength="128" readonly></div>
  <div class="field field--6"><label class="required" for="new-user-confirm">初期パスワード（確認）</label><input id="new-user-confirm" class="input" type="password" name="password_confirmation" value="" minlength="12" maxlength="128" readonly></div>
</div><div class="button-row" style="margin-top: 20px"><button id="new-user-toggle" class="button button--ghost" type="button" aria-pressed="false" disabled>パスワードを表示</button><button id="new-user-submit" class="button" type="button" disabled>登録</button></div></div></section>
@endsection
