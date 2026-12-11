@props(['id'])

<nav id="{{ $id }}" class="pagination" aria-label="ページネーション">
  <button class="pagination__button" type="button" data-page="1" disabled>前へ</button>
  <button class="pagination__button is-current" type="button" data-page="1" aria-current="page" disabled>1</button>
  <button class="pagination__button" type="button" data-page="2" disabled>2</button>
  <button class="pagination__button" type="button" data-page="2" disabled>次へ</button>
</nav>
