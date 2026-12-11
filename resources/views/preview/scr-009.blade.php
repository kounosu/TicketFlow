@extends('layouts.preview')

@section('title', '削除済み一覧')

@section('content')
<header class="page-header"><div><h1>削除済み一覧</h1><p>論理削除されたチケットを確認・復元します。</p></div><a id="trash-back" class="button button--ghost" href="/preview/SCR-005">通常一覧へ戻る</a></header>
<section class="panel" aria-labelledby="trash-title">
  <div class="panel__header"><h2 id="trash-title">削除済みチケット</h2><span class="muted">管理者向け静的表示</span></div>
  <div class="panel__body panel__body--flush table-scroll">
    <table id="trash-table" class="data-table"><thead><tr><th>番号</th><th>件名</th><th>削除日時</th><th>登録者</th><th>操作</th></tr></thead><tbody>
      <tr data-ticket-id="91" data-lock-version="7"><td>TF-000091</td><td>旧端末のアカウント削除依頼</td><td>2026/12/10 16:42</td><td>田中 次郎</td><td><input type="hidden" name="lock_version" value="" disabled><button id="trash-restore" class="button button--small button--secondary" type="button" data-ticket-id="91" data-lock-version="" disabled>復元</button></td></tr>
      <tr data-ticket-id="86" data-lock-version="2"><td>TF-000086</td><td>テスト登録</td><td>2026/12/08 11:05</td><td>山田 太郎</td><td><input type="hidden" name="lock_version" value="" disabled><button class="trash-restore button button--small button--secondary" type="button" data-ticket-id="86" data-lock-version="" disabled>復元</button></td></tr>
    </tbody></table>
  </div>
  <x-preview.pagination id="trash-page" />
</section>
<section id="confirm-dialog" class="modal-preview" role="dialog" aria-modal="true" aria-labelledby="restore-dialog-title"><div class="modal-preview__header"><h2 id="restore-dialog-title">チケットを復元</h2><span class="modal-label">静的ダイアログ例</span></div><div class="modal-preview__body">削除済みチケットを元の状態で復元しますか。</div><div class="modal-preview__footer"><button id="confirm-cancel" class="button button--ghost" type="button" disabled>取消</button><button id="confirm-ok" class="button" type="button" disabled>復元</button></div></section>
@endsection
