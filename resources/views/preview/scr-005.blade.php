@extends('layouts.preview')

@section('title', 'チケット一覧')

@section('content')
<header class="page-header">
  <div><h1>チケット一覧</h1><p>条件を指定して問い合わせ・作業依頼を確認します。</p></div>
  <div class="page-actions"><a id="ticket-board" class="button button--secondary" href="/preview/SCR-010">カンバン</a><a id="ticket-trash" class="button button--secondary" href="/preview/SCR-009">削除済み</a><a id="ticket-create" class="button" href="/preview/SCR-007">＋ 新規登録</a></div>
</header>

<section class="panel" aria-labelledby="search-title">
  <div class="panel__header"><h2 id="search-title">検索条件</h2></div>
  <div class="panel__body" role="search">
    <div class="form-grid">
      <div class="field field--4"><label for="search-keyword">キーワード</label><input id="search-keyword" class="input" type="search" name="keyword" maxlength="100" placeholder="タイトル・本文" readonly></div>
      <div class="field field--2"><label for="search-status">状態</label><select id="search-status" class="select" name="status" disabled><option>すべて</option><option>未対応</option><option>対応中</option><option>確認待ち</option><option>完了</option><option>保留</option><option>取消</option></select></div>
      <div class="field field--2"><label for="search-priority">優先度</label><select id="search-priority" class="select" name="priority" disabled><option>すべて</option><option>緊急</option><option>高</option><option>中</option><option>低</option></select></div>
      <div class="field field--2"><label for="search-category">カテゴリ</label><select id="search-category" class="select" name="category_id" disabled><option>すべて</option><option>障害・不具合</option><option>操作方法</option><option>アカウント</option></select></div>
      <div class="field field--2"><label for="search-assignee">担当者</label><select id="search-assignee" class="select" name="assignee_id" disabled><option>すべて</option><option>未割当</option><option>佐藤 花子</option></select></div>
      <div class="field field--2"><label for="search-created-from">登録日（開始）</label><input id="search-created-from" class="input" type="date" name="created_from" readonly></div>
      <div class="field field--2"><label for="search-created-to">登録日（終了）</label><input id="search-created-to" class="input" type="date" name="created_to" readonly></div>
      <div class="field field--2"><label for="search-due-from">期限（開始）</label><input id="search-due-from" class="input" type="date" name="due_from" readonly></div>
      <div class="field field--2"><label for="search-due-to">期限（終了）</label><input id="search-due-to" class="input" type="date" name="due_to" readonly></div>
      <div class="field field--2"><label class="field-label" for="search-overdue">期限条件</label><label class="checkbox-row"><input id="search-overdue" type="checkbox" name="overdue" value="1" disabled>期限超過のみ</label></div>
      <div class="field field--2"><label for="search-per-page">表示件数</label><select id="search-per-page" class="select" name="per_page" disabled><option selected>20</option><option>50</option><option>100</option></select></div>
    </div>
    <div class="toolbar" style="margin-top: 16px"><button id="search-submit" class="button" type="button" disabled>検索</button><button id="search-reset" class="button button--ghost" type="button" disabled>リセット</button><button id="search-sort" class="button button--ghost" type="button" data-sort="created_at" data-direction="desc" disabled>登録日時 ↓</button></div>
  </div>
</section>

<section class="panel" aria-labelledby="result-title">
  <div class="panel__header"><h2 id="result-title">検索結果 <output id="search-count">3件</output></h2><div class="inline-actions"><button id="ticket-bulk" class="button button--ghost" type="button" disabled>一括更新</button><button id="ticket-export" class="button button--secondary" type="button" disabled>CSV出力</button></div></div>
  <div id="loading-region" class="loading-region" aria-busy="false" hidden>読み込み中です。</div>
  <div id="empty-region" class="empty-region" hidden>該当するデータはありません。</div>
  <div class="panel__body panel__body--flush table-scroll">
    <table id="ticket-table" class="data-table">
      <thead><tr><th><input id="ticket-select-all" type="checkbox" aria-label="現在ページをすべて選択" disabled></th><th>番号</th><th>件名</th><th>カテゴリ</th><th>優先度</th><th>状態</th><th>担当</th><th>期限</th><th>更新日</th></tr></thead>
      <tbody>
        <tr data-ticket-id="105" data-lock-version="3"><td><input class="ticket-select" type="checkbox" data-ticket-id="105" data-lock-version="3" aria-label="TF-000105を選択" disabled></td><td><a class="ticket-link" href="/preview/SCR-006">TF-000105</a></td><td><a class="ticket-link" href="/preview/SCR-006">ログインできない</a></td><td>アカウント</td><td><x-preview.status tone="red">高</x-preview.status></td><td><x-preview.status tone="blue">対応中</x-preview.status></td><td>佐藤 花子</td><td>2026/12/09</td><td>2026/12/11 15:20</td></tr>
        <tr data-ticket-id="104" data-lock-version="1"><td><input class="ticket-select" type="checkbox" data-ticket-id="104" data-lock-version="1" aria-label="TF-000104を選択" disabled></td><td><a class="ticket-link" href="/preview/SCR-006">TF-000104</a></td><td><a class="ticket-link" href="/preview/SCR-006">請求書CSVの出力方法</a></td><td>操作方法</td><td><x-preview.status>中</x-preview.status></td><td><x-preview.status tone="yellow">未対応</x-preview.status></td><td>未割当</td><td>―</td><td>2026/12/11 13:05</td></tr>
        <tr data-ticket-id="103" data-lock-version="5"><td><input class="ticket-select" type="checkbox" data-ticket-id="103" data-lock-version="5" aria-label="TF-000103を選択" disabled></td><td><a class="ticket-link" href="/preview/SCR-006">TF-000103</a></td><td><a class="ticket-link" href="/preview/SCR-006">画面表示が遅い</a></td><td>障害・不具合</td><td><x-preview.status tone="yellow">緊急</x-preview.status></td><td><x-preview.status tone="purple">確認待ち</x-preview.status></td><td>鈴木 一郎</td><td>2026/12/13</td><td>2026/12/11 10:40</td></tr>
      </tbody>
    </table>
  </div>
  <x-preview.pagination id="ticket-page" />
</section>

<section class="modal-preview" aria-labelledby="bulk-title">
  <div class="modal-preview__header"><h2 id="bulk-title">一括更新</h2><span class="modal-label">静的ダイアログ例</span></div>
  <div class="modal-preview__body"><p class="muted">選択したチケットに同じ変更を適用します。対象ID・版数はdata属性に保持します。</p><div class="form-grid"><div class="field field--6"><label for="bulk-field">変更項目</label><select id="bulk-field" class="select" name="field" disabled><option>状態</option></select></div><div class="field field--6"><label for="bulk-value">変更後</label><select id="bulk-value" class="select" name="value" disabled><option>対応中</option></select></div><div class="field"><label for="bulk-reason">理由</label><textarea id="bulk-reason" class="textarea" name="reason" readonly></textarea></div></div></div>
  <div class="modal-preview__footer"><button id="confirm-cancel" class="button button--ghost" type="button" disabled>取消</button><button id="confirm-ok" class="button" type="button" disabled>更新</button></div>
</section>
@endsection
