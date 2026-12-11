@props(['title'])

<header id="app-header" class="app-header">
  <div class="app-header__leading">
    <button id="nav-toggle" class="icon-button" type="button" aria-label="メニューを開閉" aria-controls="app-sidebar" aria-expanded="false" disabled>
      <span aria-hidden="true">☰</span>
    </button>
    <nav aria-label="パンくず">
      <ol class="breadcrumbs">
        <li><a href="/preview/SCR-004">TicketFlow</a></li>
        <li aria-current="page">{{ $title }}</li>
      </ol>
    </nav>
  </div>
  <div class="app-header__actions">
    <a class="header-link" href="/preview/SCR-011" aria-label="通知一覧、未読3件">
      <span aria-hidden="true">●</span> 通知 <span class="notification-count">3</span>
    </a>
    <a class="header-link" href="/preview/SCR-012">山田 太郎</a>
    <div id="logout-form" class="logout-form" role="group" aria-label="ログアウト">
      <input type="hidden" name="_token" value="" disabled>
      <button id="logout-submit" class="button button--ghost button--small" type="button" disabled>ログアウト</button>
    </div>
  </div>
</header>
