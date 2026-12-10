@extends('frontend.layouts.master')
@section('title', $page_title)

@php
    // Panelde ara başlıklar düz paragraf olarak girilmiş: TR'de BÜYÜK HARFLE ("PROJE YÖNETİCİLERİ"), EN/BG'de yalnızca kalın; bunlar başlık olarak gösterilir
    $laborHtml = preg_replace_callback('~<p\b[^>]*>(.*?)</p>~isu', function ($m) {
        $text = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8'), " \t\n\r\0\x0B\xC2\xA0");
        $short = $text !== '' && mb_strlen($text) <= 60 && preg_match('/\p{L}/u', $text);
        $boldOnly = preg_match('~^\s*<(strong|b)\b[^>]*>.*</\1>\s*$~isu', $m[1]);
        $isHeading = $short && ($text === mb_strtoupper($text, 'UTF-8') || $boldOnly);
        return $isHeading ? '<h3>' . e($text) . '</h3>' : $m[0];
    }, (string) $labor_detail->content);
@endphp

@section('content')
    @include('frontend.module.labor.title')

    @if ($labors->count() > 1)
        <nav class="c-news-filter" aria-label="{{ optional($static_texts->get('hizmetler'))->value ?: 'Hizmetler' }}">
            <div class="container">
                <div class="c-news-filter__track">
                    @foreach ($labors as $l)
                        @php $active = $l->slug === $labor_detail->slug; @endphp
                        <a href="{{ route('labor_detail', ['slug' => $l->slug]) }}" class="c-news-filter__pill{{ $active ? ' is-active' : '' }}"
                            @if ($active) aria-current="page" @endif>{{ $l->title }}</a>
                    @endforeach
                </div>
            </div>
        </nav>
    @endif

    <article class="c-corp c-labor">
        <div class="container">
            <div class="c-corp__layout">
                <div class="c-corp__body c-labor__body c-article__body c-prose" data-reveal>
                    {!! $laborHtml !!}
                </div>

                <div class="c-faq__cta c-labor__cta" data-reveal>
                    <div>
                        <h2 class="c-faq__cta-title">{{ optional($static_texts->get('hizmet-cta-baslik'))->value ?: 'Projeniz için bizimle görüşün' }}</h2>
                        <p class="c-faq__cta-text">{{ optional($static_texts->get('hizmet-cta-metin'))->value ?: 'İhtiyaçlarınızı dinleyelim, size en uygun yol haritasını birlikte çıkaralım.' }}</p>
                    </div>
                    <a class="c-career-btn" href="{{ route('contact') }}">
                        {{ optional($static_texts->get('bize-ulasin'))->value ?: 'Bize Ulaşın' }}
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                    </a>
                </div>
            </div>
        </div>
    </article>

    @if ($all_industries->isNotEmpty())
        <section class="c-corp-ind">
            <div class="container">
                <h2 class="c-rich-heading" data-reveal>{{ optional($static_texts->get('kurumsal-sektorler-baslik'))->value ?: 'Hizmet verdiğimiz sektörler' }}</h2>
                @include('frontend.module.global.industries')
            </div>
        </section>
    @endif
@endsection
