@extends('layouts.preview')

@section('title', '操作ログ一覧')

@section('content')
<header class="page-header"><div><h1>操作ログ一覧</h1><p>管理対象の操作結果を確認します。秘密情報や本文全文は表示しません。</p></div></header>
<section class="panel" aria-labelledby="log-search-title"><div class="panel__header"><h2 id="log-search-title">検索条件</h2></div><div class="panel__body" role="search"><div class="form-grid">
  <div class="field field--3"><label for="log-from">開始日</label><input id="log-from" class="input" type="date" name="from" value="2026-11-12" readonly></div>
  <div class="field field--3"><label for="log-to">終了日</label><input id="log-to" class="input" type="date" name="to" value="2026-12-11" readonly></div>
  <div class="field field--3"><label for="log-user">実行者</label><select id="log-user" class="select" name="user_id" disabled><option>すべて</option><option>システム</option><option>管理 太郎</option><option>佐藤 花子</option></select></div>
  <div class="field field--3"><label for="log-action">操作種別</label><select id="log-action" class="select" name="action" disabled><option>すべて</option><option>チケット更新</option><option>ユーザー更新</option><option>ログイン</option></select></div>
</div><div class="button-row" style="margin-top: 16px"><button id="log-search" class="button" type="button" disabled>検索</button><a id="log-reset" class="button button--ghost" href="/preview/SCR-017">条件解除</a></div></div></section>
<section class="panel" aria-labelledby="log-list-title"><div class="panel__header"><h2 id="log-list-title">操作ログ</h2><span class="muted">日時降順</span></div><div class="panel__body panel__body--flush table-scroll"><table id="log-table" class="data-table"><thead><tr><th>日時</th><th>実行者</th><th>種別</th><th>対象</th><th>概要</th><th>結果</th></tr></thead><tbody>
  <tr><td>2026/12/11 15:20</td><td>佐藤 花子</td><td>チケット状態変更</td><td>TF-000105</td><td>未対応 → 対応中</td><td><x-preview.status tone="green">成功</x-preview.status></td></tr>
  <tr><td>2026/12/11 14:35</td><td>山田 太郎</td><td>コメント追加</td><td>TF-000105</td><td>コメントID 202</td><td><x-preview.status tone="green">成功</x-preview.status></td></tr>
  <tr><td>2026/12/11 09:00</td><td>システム</td><td>期限通知</td><td>2件</td><td>通知生成処理</td><td><x-preview.status tone="green">成功</x-preview.status></td></tr>
  <tr><td>2026/12/10 18:10</td><td>管理 太郎</td><td>ユーザー更新</td><td>ユーザーID 3</td><td>有効 → 無効</td><td><x-preview.status tone="green">成功</x-preview.status></td></tr>
</tbody></table></div><x-preview.pagination id="log-page" /></section>
@endsection
