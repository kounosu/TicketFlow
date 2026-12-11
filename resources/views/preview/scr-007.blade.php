@extends('layouts.preview')

@section('title', 'チケット登録')

@section('content')
<header class="page-header"><div><h1>チケット登録</h1><p>問い合わせ・障害・作業依頼の内容を入力します。</p></div><a id="ticket-back" class="button button--ghost" href="/preview/SCR-005">一覧へ戻る</a></header>
<div id="form-errors" class="error-summary" role="alert" hidden>入力内容をご確認ください。</div>
<section class="panel" aria-labelledby="ticket-create-title">
  <div class="panel__header"><h2 id="ticket-create-title">チケット情報</h2><span class="muted">すべてダミー入力です</span></div>
  <div class="panel__body" role="form" aria-label="チケット登録フォームの静的サンプル">
    <input type="hidden" name="_token" value="" disabled>
    <div id="ticket-source" class="alert alert--info">複製元：TF-000099（タイトル・本文・カテゴリ・優先度のみを例示転記）</div>
    <div class="form-grid">
      <div class="field field--8"><label class="required" for="ticket-title">タイトル</label><input id="ticket-title" class="input" type="text" name="title" value="ログイン後に画面が表示されない" maxlength="100" readonly aria-describedby="ticket-title-error"><p id="ticket-title-error" class="field-error" data-error-for="title" hidden></p></div>
      <div class="field field--4"><label class="required" for="ticket-category">カテゴリ</label><select id="ticket-category" class="select" name="category_id" disabled><option>障害・不具合</option><option>操作方法</option><option>アカウント</option></select></div>
      <div class="field"><label class="required" for="ticket-body">問い合わせ内容</label><textarea id="ticket-body" class="textarea textarea--tall" name="body" maxlength="5000" readonly>ログイン後、読み込み表示のまま画面が切り替わりません。Chromeの最新版で確認しています。</textarea></div>
      <div class="field field--4"><label class="required" for="ticket-priority">優先度</label><select id="ticket-priority" class="select" name="priority" disabled><option>緊急</option><option>高</option><option selected>中</option><option>低</option></select></div>
      <div class="field field--4"><label for="ticket-assignee">担当者</label><select id="ticket-assignee" class="select" name="assignee_id" disabled><option>未割当</option><option>自分に割り当てる</option><option>佐藤 花子</option></select><p class="field-help">担当者は自己割当、管理者は他者割当を選択できます。</p></div>
      <div class="field field--4"><label for="ticket-due">対応期限</label><input id="ticket-due" class="input" type="date" name="due_date" value="2026-12-18" readonly></div>
      <div class="field field--6"><label for="ticket-files">添付ファイル</label><input id="ticket-files" class="input" type="file" name="files[]" multiple disabled><p class="field-help">最大5件、各10MiB。jpg / jpeg / png / pdf / txt / csv</p></div>
      <div class="field field--6"><span class="field-label">選択ファイル</span><ul id="ticket-file-list" class="attachment-list"><li>error-screen.png <span class="muted">248 KB</span> <button class="button button--small button--ghost" type="button" disabled>選択解除</button></li></ul></div>
    </div>
    <div class="button-row" style="margin-top: 20px"><button id="ticket-submit" class="button" type="button" disabled>登録</button><a class="button button--ghost" href="/preview/SCR-005">キャンセル</a></div>
  </div>
</section>
@endsection
