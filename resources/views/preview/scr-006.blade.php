@extends('layouts.preview')

@section('title', 'チケット詳細')

@section('content')
<header class="page-header">
  <div><p class="detail-number">TF-000105</p><h1 id="detail-number" class="detail-heading">ログインできない</h1></div>
  <div class="page-actions"><a id="detail-edit" class="button button--secondary" href="/preview/SCR-008">編集</a><a id="detail-copy" class="button button--secondary" href="/preview/SCR-007">複製</a><button id="detail-delete" class="button button--danger" type="button" data-ticket-id="105" data-lock-version="3" disabled>削除</button></div>
</header>
<input id="detail-version" type="hidden" name="lock_version" value="" disabled>

<section class="panel" aria-labelledby="meta-title">
  <div class="panel__header"><h2 id="meta-title">基本情報</h2><x-preview.status tone="blue">対応中</x-preview.status></div>
  <div class="panel__body"><dl id="detail-meta" class="description-list"><div><dt>優先度</dt><dd>高</dd></div><div><dt>カテゴリ</dt><dd>アカウント</dd></div><div><dt>担当者</dt><dd>佐藤 花子</dd></div><div><dt>対応期限</dt><dd>2026/12/09</dd></div><div><dt>登録者</dt><dd>山田 太郎</dd></div><div><dt>登録日時</dt><dd>2026/12/08 09:30</dd></div><div><dt>更新日時</dt><dd>2026/12/11 15:20</dd></div><div><dt>状態</dt><dd>対応中</dd></div></dl></div>
</section>

<section class="panel" aria-labelledby="status-title">
  <div class="panel__header"><h2 id="status-title">担当・状態変更</h2><span class="muted">操作は無効化されています</span></div>
  <div class="panel__body"><div class="form-grid"><div class="field field--4"><label for="detail-assignee">担当者</label><select id="detail-assignee" class="select" name="assignee_id" disabled><option>佐藤 花子</option><option>未割当</option></select></div><div class="field field--4"><label for="detail-status">変更先</label><select id="detail-status" class="select" name="status" disabled><option>選択してください</option><option>確認待ち</option><option>保留</option></select></div><div class="field field--4"><label>&nbsp;</label><button id="detail-status-submit" class="button" type="button" disabled>状態を変更</button></div><div class="field"><label for="detail-reason">理由／回答</label><textarea id="detail-reason" class="textarea" name="reason" maxlength="2000" readonly placeholder="必要な遷移で入力"></textarea></div></div></div>
</section>

<section class="panel" aria-labelledby="detail-tabs-title">
  <h2 id="detail-tabs-title" class="sr-only">チケット情報</h2>
  <div id="detail-tabs" class="tabs" role="tablist"><button class="tab" type="button" role="tab" data-tab="body" aria-selected="true" disabled>本文</button><button class="tab" type="button" role="tab" data-tab="comments" aria-selected="false" disabled>コメント</button><button class="tab" type="button" role="tab" data-tab="attachments" aria-selected="false" disabled>添付</button><button class="tab" type="button" role="tab" data-tab="history" aria-selected="false" disabled>変更履歴</button></div>
  <div class="panel__body"><h3>問い合わせ内容</h3><p id="detail-body" class="body-copy">社内ポータルへログインしようとすると、資格情報が正しくないというメッセージが表示されます。パスワードを再確認しましたが解消しません。</p></div>
</section>

<div class="grid grid--2">
  <section class="panel" aria-labelledby="comments-title"><div class="panel__header"><h2 id="comments-title">コメント</h2><span class="muted">2件</span></div><div class="panel__body"><ul id="comment-list" class="comment-list"><li class="comment" data-comment-id="201"><div class="comment__meta"><strong>佐藤 花子</strong><time datetime="2026-12-11T14:10:00+09:00">2026/12/11 14:10</time></div><p>状況を確認しています。ブラウザの種類を教えてください。</p><div class="inline-actions" style="margin-top: 9px"><button id="comment-edit" class="button button--small button--ghost" type="button" data-comment-id="201" disabled>編集</button><button id="comment-delete" class="button button--small button--danger" type="button" data-comment-id="201" disabled>削除</button></div></li><li class="comment" data-comment-id="202"><div class="comment__meta"><strong>山田 太郎</strong><time datetime="2026-12-11T14:35:00+09:00">2026/12/11 14:35</time></div><p>Chrome で発生しています。</p></li></ul><div class="field" style="margin-top: 15px"><label for="comment-body">コメント</label><textarea id="comment-body" class="textarea" name="body" maxlength="2000" readonly></textarea></div><button id="comment-submit" class="button" type="button" disabled>投稿</button></div></section>
  <section class="panel" aria-labelledby="attachments-title"><div class="panel__header"><h2 id="attachments-title">添付ファイル</h2><span class="muted">2 / 5件</span></div><div class="panel__body"><ul id="attachment-list" class="attachment-list"><li data-file-id="501"><strong>error-screen.png</strong><br><span class="muted">248 KB・2026/12/11 14:36</span> <a id="attachment-download" class="attachment-download" data-file-id="501" href="/preview/SCR-006">ダウンロード</a> <button id="attachment-preview" class="button button--small button--ghost" type="button" data-file-id="501" disabled>プレビュー</button></li><li data-file-id="502"><strong>environment.txt</strong><br><span class="muted">3 KB・2026/12/11 14:37</span> <a class="attachment-download" data-file-id="502" href="/preview/SCR-006">ダウンロード</a></li></ul><div class="field" style="margin-top: 16px"><label for="attachment-files">添付選択</label><input id="attachment-files" class="input" type="file" name="files[]" multiple disabled></div><button id="attachment-upload" class="button" type="button" disabled>アップロード</button></div></section>
</div>

<section class="panel" aria-labelledby="history-title"><div class="panel__header"><h2 id="history-title">変更履歴</h2><span class="muted">Phase 3以降の表示例</span></div><div class="panel__body panel__body--flush table-scroll"><table id="history-list" class="data-table"><thead><tr><th>日時</th><th>変更者</th><th>項目</th><th>変更前</th><th>変更後</th></tr></thead><tbody><tr><td>2026/12/11 15:20</td><td>佐藤 花子</td><td>状態</td><td>未対応</td><td>対応中</td></tr><tr><td>2026/12/11 15:18</td><td>佐藤 花子</td><td>担当者</td><td>未割当</td><td>佐藤 花子</td></tr></tbody></table></div></section>

<section id="confirm-dialog" class="modal-preview" role="dialog" aria-modal="true" aria-labelledby="delete-dialog-title"><div class="modal-preview__header"><h2 id="delete-dialog-title">チケットを削除</h2><span class="modal-label">静的ダイアログ例</span></div><div class="modal-preview__body">TF-000105「ログインできない」を削除しますか。復元は管理者のみ行えます。</div><div class="modal-preview__footer"><button id="confirm-cancel" class="button button--ghost" type="button" disabled>取消</button><button id="confirm-ok" class="button button--danger" type="button" disabled>削除</button></div></section>
@endsection
