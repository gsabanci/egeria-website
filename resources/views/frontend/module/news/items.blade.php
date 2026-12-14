{{-- Haber listesi: tüm haberler eşit boyutta, üçlü ızgarada --}}
<section class="c-news-list">
    <div class="container">
        @if ($news->isEmpty())
            <p class="c-news-list__empty">{{ optional($static_texts->get('haber-yok'))->value ?: 'Bu kategoride henüz içerik yok.' }}</p>
        @else
            <div class="c-news-grid">
                @foreach ($news as $n)
                    @include('frontend.module.news.card', ['n' => $n, 'cats' => $categories_by_guid, 'delay' => ($loop->index % 3) * 0.08])
                @endforeach
            </div>
        @endif

        @include('frontend.module.global.pagination', ['paginator' => $news])
    </div>
</section>
