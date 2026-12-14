<section class="c-page-hero c-hero c-labor-hero">
    <div class="c-hero__glow c-hero__glow--1" aria-hidden="true"></div>
    <div class="c-hero__glow c-hero__glow--2" aria-hidden="true"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <nav class="c-breadcrumb" aria-label="breadcrumb" data-reveal="fade">
                    <div class="c-breadcrumb__item"><a href="/">Egeria</a> <span>/</span></div>
                    <div class="c-breadcrumb__item">{{ optional($static_texts->get('hizmetler'))->value ?: 'Hizmetler' }} <span>/</span></div>
                    <div class="c-breadcrumb__item c-breadcrumb__item--last">{{ $labor_detail->title }}</div>
                </nav>
                <h1 class="c-page-hero__title" data-split>{{ $labor_detail->title }}</h1>
            </div>
        </div>
    </div>
</section>
