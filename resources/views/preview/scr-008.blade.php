@extends('layouts.preview')

@section('title', 'チケット編集')

@section('content')
<header class="page-header"><div><h1>チケット編集</h1><p>TF-000105 の変更可能な項目を編集します。</p></div><a id="edit-back" class="button button--ghost" href="/preview/SCR-006">詳細へ戻る</a></header>
<div id="edit-conflict" class="alert alert--warning" role="alert">競合メッセージの表示例：他のユーザーが更新しました。<a href="/preview/SCR-008">最新情報を再読込</a>し、入力内容と比較してください。</div>
<div id="form-errors" class="error-summary" role="alert" hidden>入力内容をご確認ください。</div>
<section class="panel" aria-labelledby="ticket-edit-title">
  <div class="panel__header"><h2 id="ticket-edit-title">編集内容</h2><span id="edit-status"><x-preview.status tone="blue">対応中</x-preview.status></span></div>
  <div class="panel__body" role="form" aria-label="チケット編集フォームの静的サンプル">
    <input type="hidden" name="_token" value="" disabled>
    <input id="edit-version" type="hidden" name="lock_version" value="" disabled>
    <div class="form-grid">
      <div class="field field--8"><label class="required" for="ticket-title">タイトル</label><input id="ticket-title" class="input" type="text" name="title" value="ログインできない" maxlength="100" readonly></div>
      <div class="field field--4"><label class="required" for="ticket-category">カテゴリ</label><select id="ticket-category" class="select" name="category_id" disabled><option>アカウント</option><option>障害・不具合</option></select></div>
      <div class="field"><label class="required" for="ticket-body">問い合わせ内容</label><textarea id="ticket-body" class="textarea textarea--tall" name="body" maxlength="5000" readonly>社内ポータルへログインしようとすると、資格情報が正しくないというメッセージが表示されます。</textarea></div>
      <div class="field field--4"><label class="required" for="ticket-priority">優先度</label><select id="ticket-priority" class="select" name="priority" disabled><option>高</option><option>中</option><option>低</option></select></div>
      <div class="field field--4"><label for="ticket-assignee">担当者</label><select id="ticket-assignee" class="select" name="assignee_id" disabled><option>佐藤 花子</option><option>未割当</option></select></div>
      <div class="field field--4"><label for="ticket-due">対応期限</label><input id="ticket-due" class="input" type="date" name="due_date" value="2026-12-09" readonly><p class="field-help">既存の過去日は変更しなければ維持できます。</p></div>
    </div>
    <div class="button-row" style="margin-top: 20px"><button id="edit-submit" class="button" type="button" disabled>保存</button><a class="button button--ghost" href="/preview/SCR-006">変更せず戻る</a></div>
  </div>
</section>
@endsection
