{{-- Bizden haberler: en yeni dokuz haber, haberler sayfasındaki kartlarla aynı --}}
@if ($news->isNotEmpty())
    <section class="c-home-news">
        <div class="container">
            <div class="c-home-off__head">
                <div data-reveal>
                    <span class="c-about__eyebrow">{{ optional($static_texts->get('haberler'))->value ?: 'Haberler' }}</span>
                    <h2 class="c-rich-heading">{{ optional($haberler_baslik)->text }}</h2>
                    @if (optional($haberler_alt_baslik)->text)
                        <p class="c-home-ind__desc">{{ $haberler_alt_baslik->text }}</p>
                    @endif
                </div>
                <a class="c-article__back c-home-off__more" href="{{ route('news') }}" data-reveal data-reveal-delay="0.1">
                    {{ optional($static_texts->get('haber-tum-haberler'))->value ?: 'Tüm haberler' }}
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                </a>
            </div>
            <div class="c-news-grid">
                @foreach ($news as $n)
                    @include('frontend.module.news.card', ['n' => $n, 'cats' => $news_categories, 'delay' => ($loop->index % 3) * 0.08])
                @endforeach
            </div>
        </div>
    </section>
@endif
