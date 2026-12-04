<!-- jumbotron section -->
<link rel="preload" href="{{ asset('frontend/assets/images/hero-bg.webp') }}" as="image" media="(min-width: 768px)">
<link rel="preload" href="{{ asset('frontend/assets/images/hero-bg-mobile.webp') }}" as="image" media="(max-width: 767.98px)">

@php
    $heroLink = $giris_banner_link->text ?? null;
    $heroLinkHref = !empty($heroLink) ? $heroLink : '#hakkimizda';
    $heroLinkText = trim(optional($static_texts->get('detay-metin'))->value . ' ' . optional($static_texts->get('detay-link'))->value);
@endphp

<section class="c-section c-section--jumbotron c-hero jarallax">
    <div class="c-hero__glow c-hero__glow--1" aria-hidden="true"></div>
    <div class="c-hero__glow c-hero__glow--2" aria-hidden="true"></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-11 col-xl-10">
                <span class="c-hero__eyebrow" lang="en" data-reveal="fade">IFS Authorized Partner</span>

                <h1 class="c-title__heading c-title__heading--white h2 c-hero__title" data-split>
                    {{ $giris_banner->text }}
                </h1>

                @if (!is_null($giris_banner_subdesc->text))
                    <p class="c-hero__desc" data-reveal data-reveal-delay="0.5">
                        {{ $giris_banner_subdesc->text }}
                    </p>
                @endif

                <div class="c-hero__actions" data-reveal data-reveal-delay="0.65">
                    <a href="#modalComponent" class="c-hero__btn c-hero__btn--primary" data-toggle="modal"
                        data-target="#modalComponent">
                        {{ $menuCategories['demo-talep-et'] ?? 'Demo' }}
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </a>
                    @if ($heroLinkText !== '')
                        <a href="{{ $heroLinkHref }}" class="c-hero__btn c-hero__btn--ghost"
                            @if (!empty($heroLink)) target="_blank" rel="noopener" @endif>
                            {{ $heroLinkText }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <a href="#hakkimizda" class="c-hero__scroll" aria-label="{{ optional($static_texts->get('detay-link'))->value ?? 'Aşağı' }}"><span></span></a>
</section>

@include('frontend.module.homepage.stats')
