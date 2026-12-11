<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="">
  <title>@yield('title') | TicketFlow</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="preview-body @hasSection('guest') preview-body--guest @endif">
  <a class="skip-link" href="#main-content">本文へ移動</a>
  @hasSection('guest')
    <main id="main-content" class="guest-main">
      @yield('content')
    </main>
  @else
    <div class="app-shell">
      <x-preview.sidebar />
      <div class="app-column">
        <x-preview.header :title="trim($__env->yieldContent('title'))" />
        <main id="main-content" class="main-content" tabindex="-1">
          <div class="preview-banner" role="note">
            <strong>静的プレビュー</strong>
            <span>表示中のデータはすべてダミーです。操作・送信・認証・DB処理は実装されていません。</span>
          </div>
          <div id="flash-message" class="flash-message" role="status" aria-live="polite" hidden></div>
          <div id="toast-region" class="toast-region" aria-live="polite"></div>
          @yield('content')
        </main>
      </div>
    </div>
  @endif
</body>
</html>
