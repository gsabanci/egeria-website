<!-- about us section -->
@php
    // Panelden girilen metnin ilk paragrafı büyük giriş cümlesi olarak gösterilir
    $aboutParts = collect(preg_split('/(?:<br\s*\/?>\s*(?:&nbsp;)?\s*){2,}|<\/p>\s*<p[^>]*>/i', (string) $aboutus->text))
        ->map(function ($part) {
            return trim(preg_replace('/^\s*<p[^>]*>|<\/p>\s*$/i', '', $part));
        })
        ->filter(function ($part) {
            return trim(strip_tags(html_entity_decode($part))) !== '';
        })
        ->values();
    $aboutLead = $aboutParts->first();
    $moreText = optional($static_texts->get('daha-fazla-metin'))->value;
@endphp

<section id="hakkimizda" class="c-section c-section--md-top c-about">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-6 order-2 order-lg-1" data-reveal="left">
                <span class="c-about__eyebrow">{{ $aboutus->title }}</span>

                @if ($aboutLead)
                    <div class="c-about__lead">{!! $aboutLead !!}</div>
                @endif

                {{-- Metnin tamamı Kurumsal > Hakkımızda sayfasında; ana sayfada sadece giriş paragrafı --}}
                <a href="{{ route('corporate_detail', ['slug' => 'hakkimizda']) }}" class="c-about__more-link">
                    <span>{{ $moreText }}</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>

            <div class="col-12 col-lg-6 order-1 order-lg-2" data-reveal="zoom" data-reveal-delay="0.1">
                @include('frontend.module.homepage.about_visual')
            </div>
        </div>

        <div class="row u-pd-t-40">
            @foreach ($aboutus_cards as $ac)
                <div class="col-lg-3 col-md-6 u-mg-t-30" data-reveal data-reveal-delay="{{ number_format(($loop->index % 4) * 0.1, 1) }}">
                    @php $cardLink = !is_null($ac->link) ? url($ac->link) : null; @endphp
                    <{{ $cardLink ? 'a' : 'div' }} @if ($cardLink) href="{{ $cardLink }}" @endif class="c-about-card">
                        <span class="c-about-card__title">{{ $ac->title }}</span>
                        <span class="c-about-card__desc">{{ $ac->content }}</span>
                        @if ($cardLink)
                            <span class="c-about-card__link">
                                {{ $moreText }}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </span>
                        @endif
                    </{{ $cardLink ? 'a' : 'div' }}>
                </div>
            @endforeach
        </div>
    </div>
</section>
