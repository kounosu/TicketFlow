@extends('layouts.preview')

@section('title', 'ユーザー編集')

@section('content')
<header class="page-header"><div><h1>ユーザー編集</h1><p>ロール・有効状態を含む利用者情報を変更します。</p></div><a id="edit-user-back" class="button button--ghost" href="/preview/SCR-013">一覧へ戻る</a></header>
<div class="alert alert--warning" role="note">最後の有効な管理者を無効化または降格することはできません。</div>
<div id="form-errors" class="error-summary" role="alert" hidden>入力内容をご確認ください。</div>
<section class="panel" aria-labelledby="edit-user-title"><div class="panel__header"><h2 id="edit-user-title">ユーザー情報</h2><span class="muted">管理者向け静的表示</span></div><div class="panel__body" role="form" aria-label="ユーザー編集フォームの静的サンプル">
  <input type="hidden" name="_token" value="" disabled>
  <input id="edit-user-updated-at" type="hidden" name="updated_at" value="" disabled>
  <input id="edit-user-snapshot" type="hidden" name="edit_snapshot" value="" disabled>
  <div class="form-grid">
    <div class="field field--3"><span class="field-label">ユーザーID</span><p id="edit-user-id">1</p></div>
    <div class="field field--5"><label class="required" for="edit-user-name">氏名</label><input id="edit-user-name" class="input" type="text" name="name" value="管理 太郎" maxlength="100" readonly></div>
    <div class="field field--4"><label class="required" for="edit-user-email">メールアドレス</label><input id="edit-user-email" class="input" type="email" name="email" value="admin@example.test" maxlength="254" readonly></div>
    <div class="field field--6"><label class="required" for="edit-user-role">ロール</label><select id="edit-user-role" class="select" name="role_id" disabled><option>一般ユーザー</option><option>対応担当者</option><option selected>管理者</option></select></div>
    <div class="field field--6"><label class="required" for="edit-user-active">有効状態</label><select id="edit-user-active" class="select" name="active" disabled><option value="1" selected>有効</option><option value="0">無効</option></select></div>
  </div>
  <div class="button-row" style="margin-top: 20px"><button id="edit-user-submit" class="button" type="button" disabled>変更内容を確認</button><a class="button button--ghost" href="/preview/SCR-013">キャンセル</a></div>
</div></section>
<section id="confirm-dialog" class="modal-preview" role="dialog" aria-modal="true" aria-labelledby="user-confirm-title"><div class="modal-preview__header"><h2 id="user-confirm-title">ユーザー変更の確認</h2><span class="modal-label">静的ダイアログ例</span></div><div class="modal-preview__body"><dl class="description-list"><div><dt>対象</dt><dd>管理 太郎</dd></div><div><dt>ロール</dt><dd>管理者</dd></div><div><dt>有効状態</dt><dd>有効</dd></div></dl><p class="muted">保存時にupdated_atと署名済みスナップショットを照合します。</p></div><div class="modal-preview__footer"><button id="confirm-cancel" class="button button--ghost" type="button" disabled>取消</button><button id="confirm-ok" class="button" type="button" disabled>保存</button></div></section>
@endsection
