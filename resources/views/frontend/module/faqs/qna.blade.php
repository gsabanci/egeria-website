{{-- Sık sorulan sorular: yerel <details> akordeonu (JS gerekmez), ilk soru açık --}}
<section class="c-faq">
    <div class="container">
        <div class="c-faq__wrap">
            <div class="c-faq__list">
                @foreach ($faq as $key => $f)
                    <details class="c-faq__item" @if ($key === 0) open @endif data-reveal data-reveal-delay="{{ number_format(min($key, 6) * 0.05, 2) }}">
                        <summary class="c-faq__q">
                            <span class="c-faq__num" aria-hidden="true">{{ str_pad($key + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="c-faq__title">{{ $f->title }}</span>
                            <span class="c-faq__toggle" aria-hidden="true"></span>
                        </summary>
                        <div class="c-faq__a c-article__body c-prose">
                            {!! $f->description !!}
                        </div>
                    </details>
                @endforeach
            </div>

            <div class="c-faq__cta" data-reveal>
                <div>
                    <h2 class="c-faq__cta-title">{{ optional($static_texts->get('sss-cta-baslik'))->value ?: 'Sorunuzun cevabını bulamadınız mı?' }}</h2>
                    <p class="c-faq__cta-text">{{ optional($static_texts->get('sss-cta-metin'))->value ?: 'Ekibimize yazın, en kısa sürede size dönüş yapalım.' }}</p>
                </div>
                <a class="c-career-btn" href="{{ route('contact') }}">
                    {{ optional($static_texts->get('bize-ulasin'))->value ?: 'Bize Ulaşın' }}
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                </a>
            </div>
        </div>
    </div>
</section>
