@extends('layouts.preview')

@section('title', 'ダッシュボード')

@section('content')
<header class="page-header">
  <div><h1>ダッシュボード</h1><p>チケットの状況と対応が必要な項目を確認できます。</p></div>
  <a id="dash-create" class="button" href="/preview/SCR-007">＋ 新規登録</a>
</header>

<section id="dash-status-cards" class="stats-grid" aria-label="状態別チケット件数">
  <a class="stat-card" data-status="unassigned" href="/preview/SCR-005"><span class="stat-card__label">未対応</span><span class="stat-card__value">12<small>件</small></span></a>
  <a class="stat-card" data-status="in_progress" href="/preview/SCR-005"><span class="stat-card__label">対応中</span><span class="stat-card__value">8<small>件</small></span></a>
  <a class="stat-card" data-status="waiting" href="/preview/SCR-005"><span class="stat-card__label">確認待ち</span><span class="stat-card__value">5<small>件</small></span></a>
  <a class="stat-card" data-status="completed" href="/preview/SCR-005"><span class="stat-card__label">完了</span><span class="stat-card__value">34<small>件</small></span></a>
  <a class="stat-card" data-status="on_hold" href="/preview/SCR-005"><span class="stat-card__label">保留</span><span class="stat-card__value">2<small>件</small></span></a>
  <a class="stat-card" data-status="cancelled" href="/preview/SCR-005"><span class="stat-card__label">取消</span><span class="stat-card__value">1<small>件</small></span></a>
</section>

<div class="grid grid--2">
  <section class="panel" aria-labelledby="month-chart-title">
    <div class="panel__header"><h2 id="month-chart-title">月別登録件数</h2><span class="muted">直近12か月</span></div>
    <div id="dash-month-chart" class="panel__body">
      <div class="chart-placeholder" role="img" aria-label="月別登録件数。7月から12月まで、8件、11件、9件、15件、12件、18件">
        <div class="chart-bar" style="--height: 42%"><span>7月</span></div><div class="chart-bar" style="--height: 57%"><span>8月</span></div><div class="chart-bar" style="--height: 48%"><span>9月</span></div><div class="chart-bar" style="--height: 72%"><span>10月</span></div><div class="chart-bar" style="--height: 61%"><span>11月</span></div><div class="chart-bar" style="--height: 88%"><span>12月</span></div>
      </div>
      <table class="sr-only"><caption>月別登録件数</caption><tbody><tr><th>7月</th><td>8</td></tr><tr><th>8月</th><td>11</td></tr><tr><th>9月</th><td>9</td></tr><tr><th>10月</th><td>15</td></tr><tr><th>11月</th><td>12</td></tr><tr><th>12月</th><td>18</td></tr></tbody></table>
    </div>
  </section>
  <section class="panel" aria-labelledby="assignee-title">
    <div class="panel__header"><h2 id="assignee-title">担当者別集計</h2><span class="muted">担当者・管理者向け</span></div>
    <div class="panel__body panel__body--flush table-scroll">
      <table id="dash-assignee-table" class="data-table"><thead><tr><th>担当者</th><th>未対応</th><th>対応中</th><th>合計</th></tr></thead><tbody><tr><td>佐藤 花子</td><td>2</td><td>4</td><td>6</td></tr><tr><td>鈴木 一郎</td><td>1</td><td>3</td><td>4</td></tr><tr><td>未割当</td><td>9</td><td>0</td><td>9</td></tr></tbody></table>
    </div>
  </section>
</div>

<section class="panel" aria-labelledby="overdue-title">
  <div class="panel__header"><h2 id="overdue-title">期限超過</h2><a id="dash-overdue-more" href="/preview/SCR-005">すべて確認</a></div>
  <div class="panel__body panel__body--flush table-scroll">
    <table id="dash-overdue-table" class="data-table"><thead><tr><th>番号</th><th>件名</th><th>期限</th><th>担当者</th><th>状態</th></tr></thead><tbody><tr><td><a class="ticket-link" href="/preview/SCR-006">TF-000105</a></td><td>ログインできない</td><td>2026/12/09</td><td>佐藤 花子</td><td><x-preview.status tone="blue">対応中</x-preview.status></td></tr><tr><td><a class="ticket-link" href="/preview/SCR-006">TF-000098</a></td><td>帳票の表示崩れ</td><td>2026/12/10</td><td>未割当</td><td><x-preview.status tone="yellow">未対応</x-preview.status></td></tr></tbody></table>
  </div>
</section>
@endsection
