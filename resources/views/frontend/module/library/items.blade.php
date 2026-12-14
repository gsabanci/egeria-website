{{-- Doküman listesi: haberlerle aynı eşit ızgara --}}
<section class="c-news-list c-lib-list">
    <div class="container">
        @if ($libs->isEmpty())
            <p class="c-news-list__empty">{{ optional($static_texts->get('haber-yok'))->value ?: 'Bu kategoride henüz içerik yok.' }}</p>
        @else
            <div class="c-news-grid">
                @foreach ($libs as $lib)
                    @include('frontend.module.library.card', ['lib' => $lib, 'cats' => $categories_by_slug, 'delay' => ($loop->index % 3) * 0.08])
                @endforeach
            </div>
        @endif

        @include('frontend.module.global.pagination', ['paginator' => $libs])
    </div>
</section>
