{{-- Haberler listesi üst alanı --}}
@php
    $listTitle = optional($haberler_detay_baslik)->text ?: 'Haberler';
@endphp
<section class="c-page-hero c-hero c-news-hero">
    <div class="c-hero__glow c-hero__glow--1" aria-hidden="true"></div>
    <div class="c-hero__glow c-hero__glow--2" aria-hidden="true"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <nav class="c-breadcrumb" aria-label="breadcrumb" data-reveal="fade">
                    <div class="c-breadcrumb__item"><a href="/">Egeria</a> <span>/</span></div>
                    @if (!$is_main)
                        <div class="c-breadcrumb__item"><a href="{{ route('news') }}">{{ $listTitle }}</a> <span>/</span></div>
                        <div class="c-breadcrumb__item c-breadcrumb__item--last">{{ $news_cat_title }}</div>
                    @else
                        <div class="c-breadcrumb__item c-breadcrumb__item--last">{{ $listTitle }}</div>
                    @endif
                </nav>
                <h1 class="c-page-hero__title" data-split>{{ $is_main ? $listTitle : $news_cat_title }}</h1>
                @if (optional($haberler_detay_alt_baslik)->text)
                    <p class="c-hero__desc c-page-hero__desc" data-reveal data-reveal-delay="0.45">{{ $haberler_detay_alt_baslik->text }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
