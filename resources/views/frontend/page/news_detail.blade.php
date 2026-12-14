@extends('frontend.layouts.master')
@section('title', $page_title)

@php
    $listTitle = optional($haberler_detay_baslik)->text ?: (optional($static_texts->get('haberler'))->value ?: 'Haberler');
    $shareUrl = url()->current();
    // kısa açıklama çoğu haberde metnin ilk cümleleriyle aynı; o durumda tekrar gösterilmez
    $norm = function ($t) { return mb_strtolower(preg_replace('/\s+/u', ' ', trim(html_entity_decode(strip_tags((string) $t), ENT_QUOTES, 'UTF-8')))); };
    $leadText = $norm($news_detail->short_desc);
    $showLead = $leadText !== '' && mb_strpos($norm($news_detail->detail), mb_substr(rtrim($leadText, '.… '), 0, 60)) === false;
    $readLabel = str_replace(':n', $read_minutes, optional($static_texts->get('haber-okuma-suresi'))->value ?: ':n dk okuma');
@endphp

@section('content')
    <section class="c-page-hero c-hero c-article-hero">
        <div class="c-hero__glow c-hero__glow--1" aria-hidden="true"></div>
        <div class="c-hero__glow c-hero__glow--2" aria-hidden="true"></div>
        <div class="container">
            <div class="c-article__col">
                <nav class="c-breadcrumb" aria-label="breadcrumb" data-reveal="fade">
                    <div class="c-breadcrumb__item"><a href="/">Egeria</a> <span>/</span></div>
                    @if ($news_category)
                        <div class="c-breadcrumb__item"><a href="{{ route('news') }}">{{ $listTitle }}</a> <span>/</span></div>
                        <div class="c-breadcrumb__item c-breadcrumb__item--last">
                            <a href="{{ route('news_category', ['slug' => $news_category->slug]) }}">{{ $news_category->name }}</a>
                        </div>
                    @else
                        <div class="c-breadcrumb__item c-breadcrumb__item--last"><a href="{{ route('news') }}">{{ $listTitle }}</a></div>
                    @endif
                </nav>
                <h1 class="c-article-hero__title" data-reveal>{{ $news_detail->title }}</h1>
                <div class="c-article-hero__meta" data-reveal data-reveal-delay="0.15">
                    @if ($news_category)
                        <a class="c-article-hero__cat" href="{{ route('news_category', ['slug' => $news_category->slug]) }}">{{ $news_category->name }}</a>
                    @endif
                    <time datetime="{{ optional($news_detail->created_at)->toDateString() }}">{{ \App\Support\Dates::long($news_detail->created_at) }}</time>
                    <span class="c-article-hero__dot" aria-hidden="true"></span>
                    <span>{{ $readLabel }}</span>
                </div>
            </div>
        </div>
    </section>

    <article class="c-article">
        <div class="container">
            @if ($news_detail->image)
                <figure class="c-article__figure" data-reveal>
                    <img src="{{ asset('/storage/news_photos/' . $news_detail->image) }}" alt="{{ $news_detail->title }}">
                </figure>
            @endif

            <div class="c-article__col">
                @if ($showLead)
                    <p class="c-article__lead" data-reveal>{{ $news_detail->short_desc }}</p>
                @endif

                <div class="c-article__body c-prose">
                    {!! $news_detail->detail !!}
                </div>

                <div class="c-article__foot">
                    <a class="c-article__back" href="{{ route('news') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6" /></svg>
                        {{ optional($static_texts->get('haber-tum-haberler'))->value ?: 'Tüm haberler' }}
                    </a>
                    <div class="c-share">
                        <span class="c-share__label">{{ optional($static_texts->get('haber-paylas'))->value ?: 'Paylaş' }}</span>
                        <a class="c-share__btn" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="LinkedIn">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.5h4v11H3zM9.5 9.5h3.8v1.6h.06c.53-1 1.83-2.06 3.77-2.06 4.03 0 4.77 2.65 4.77 6.1v5.36h-4v-4.75c0-1.13-.02-2.6-1.58-2.6-1.59 0-1.83 1.24-1.83 2.52v4.83h-4z"/></svg>
                        </a>
                        <a class="c-share__btn" href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($news_detail->title) }}" target="_blank" rel="noopener" aria-label="X">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.75 3h3.07l-6.7 7.66L22 21h-6.17l-4.83-6.32L5.46 21H2.39l7.17-8.2L2 3h6.33l4.37 5.77zm-1.08 16.17h1.7L7.4 4.73H5.58z"/></svg>
                        </a>
                        <button type="button" class="c-share__btn" data-copy-link="{{ $shareUrl }}"
                            data-copied-label="{{ optional($static_texts->get('haber-link-kopyalandi'))->value ?: 'Kopyalandı' }}"
                            aria-label="{{ optional($static_texts->get('haber-link-kopyala'))->value ?: 'Bağlantıyı kopyala' }}"
                            title="{{ optional($static_texts->get('haber-link-kopyala'))->value ?: 'Bağlantıyı kopyala' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.5 1.5" /><path d="M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.5-1.5" /></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </article>

    @if ($other_news->isNotEmpty())
        <section class="c-news-related">
            <div class="container">
                <h2 class="c-rich-heading" data-reveal>{{ optional($static_texts->get('haber-diger'))->value ?: 'Bunlar da ilginizi çekebilir' }}</h2>
                <div class="c-news-grid">
                    @foreach ($other_news as $n)
                        @include('frontend.module.news.card', ['n' => $n, 'cats' => $categories_by_guid, 'delay' => $loop->index * 0.08])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
