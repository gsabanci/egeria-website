{{--
    Çözüm / sektör detay sayfası giriş alanı.
    Değişkenler: $item (Service ya da Industry), $sectionLabel (ör. "Sektörler")
--}}
@php
    $heroImage = !empty($item->image) ? asset('/storage/industry_photos/' . $item->image) : null;
    $detailText = trim(optional($static_texts->get('detay-metin'))->value . ' ' . optional($static_texts->get('detay-link'))->value);
@endphp

<section class="c-page-hero c-hero">
    <div class="c-hero__glow c-hero__glow--1" aria-hidden="true"></div>
    <div class="c-hero__glow c-hero__glow--2" aria-hidden="true"></div>

    <div class="container">
        <div class="row align-items-center">
            <div class="{{ $heroImage ? 'col-lg-6' : 'col-lg-10' }}">
                <nav class="c-breadcrumb" aria-label="breadcrumb" data-reveal="fade">
                    <div class="c-breadcrumb__item"><a href="/">Egeria</a> <span>/</span></div>
                    <div class="c-breadcrumb__item">{{ $sectionLabel }} <span>/</span></div>
                    <div class="c-breadcrumb__item c-breadcrumb__item--last">{{ $item->name }}</div>
                </nav>

                <span class="c-hero__eyebrow" data-reveal="fade" data-reveal-delay="0.1">{{ $item->name }}</span>

                <h1 class="c-page-hero__title" data-split>{{ $item->first_title }}</h1>

                @if (trim(strip_tags((string) $item->first_title_subtitle)) !== '')
                    <div class="c-hero__desc c-page-hero__desc" data-reveal data-reveal-delay="0.45">
                        {!! $item->first_title_subtitle !!}
                    </div>
                @endif

                <div class="c-hero__actions" data-reveal data-reveal-delay="0.6">
                    <a href="#modalComponent" class="c-hero__btn c-hero__btn--primary" data-toggle="modal"
                        data-target="#modalComponent">
                        {{ $menuCategories['demo-talep-et'] ?? 'Demo' }}
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </a>
                    @if ($detailText !== '')
                        <a href="#icerik" class="c-hero__btn c-hero__btn--ghost">{{ $detailText }}</a>
                    @endif
                </div>
            </div>

            @if ($heroImage)
                <div class="col-lg-6">
                    <div class="c-page-hero__visual" data-reveal="zoom" data-reveal-delay="0.25">
                        <div class="c-page-hero__frame">
                            <img src="{{ $heroImage }}" alt="{{ $item->name }}" fetchpriority="high">
                        </div>
                        <span class="c-page-hero__chip" aria-hidden="true">{{ $item->name }}</span>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
