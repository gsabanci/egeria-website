@php
    $libTitle = optional($kutuphane_detay_baslik)->text ?: 'Kütüphane';
    $libSub = trim(html_entity_decode(strip_tags((string) optional($kutuphane_detay_alt_baslik)->text), ENT_QUOTES, 'UTF-8'));
@endphp
<section class="c-page-hero c-hero c-lib-hero">
    <div class="c-hero__glow c-hero__glow--1" aria-hidden="true"></div>
    <div class="c-hero__glow c-hero__glow--2" aria-hidden="true"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <nav class="c-breadcrumb" aria-label="breadcrumb" data-reveal="fade">
                    <div class="c-breadcrumb__item"><a href="/">Egeria</a> <span>/</span></div>
                    @if (isset($libs_cat_title))
                        <div class="c-breadcrumb__item"><a href="{{ route('libraries') }}">{{ $libTitle }}</a> <span>/</span></div>
                        <div class="c-breadcrumb__item c-breadcrumb__item--last">{{ $libs_cat_title }}</div>
                    @else
                        <div class="c-breadcrumb__item c-breadcrumb__item--last">{{ $libTitle }}</div>
                    @endif
                </nav>
                <h1 class="c-page-hero__title" data-split>{{ $libs_cat_title ?? $libTitle }}</h1>
                @if ($libSub !== '')
                    <p class="c-hero__desc c-page-hero__desc" data-reveal data-reveal-delay="0.45">{{ $libSub }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
