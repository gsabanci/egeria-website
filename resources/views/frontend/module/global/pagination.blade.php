{{-- Site genelinde sayfalama: $paginator bir LengthAwarePaginator olmalı --}}
@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $window = collect(range(max(1, $current - 2), min($last, $current + 2)));
    @endphp
    <nav class="c-pagination" aria-label="Sayfalama">
        @if ($paginator->onFirstPage())
            <span class="c-pagination__item c-pagination__item--disabled" aria-hidden="true">&lsaquo;</span>
        @else
            <a class="c-pagination__item" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
        @endif

        @if ($window->first() > 1)
            <a class="c-pagination__item" href="{{ $paginator->url(1) }}">1</a>
            @if ($window->first() > 2)<span class="c-pagination__gap">&hellip;</span>@endif
        @endif

        @foreach ($window as $page)
            @if ($page == $current)
                <span class="c-pagination__item c-pagination__item--active" aria-current="page">{{ $page }}</span>
            @else
                <a class="c-pagination__item" href="{{ $paginator->url($page) }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($window->last() < $last)
            @if ($window->last() < $last - 1)<span class="c-pagination__gap">&hellip;</span>@endif
            <a class="c-pagination__item" href="{{ $paginator->url($last) }}">{{ $last }}</a>
        @endif

        @if ($paginator->hasMorePages())
            <a class="c-pagination__item" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
        @else
            <span class="c-pagination__item c-pagination__item--disabled" aria-hidden="true">&rsaquo;</span>
        @endif
    </nav>
@endif
