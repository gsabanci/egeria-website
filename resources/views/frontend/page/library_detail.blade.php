@extends('frontend.layouts.master')
@section('title', $page_title)

@php
    $libTitle = optional($kutuphane_detay_baslik)->text ?: 'Kütüphane';
    $fileUrl = $lib_detail->docname ? route('lib_file', $lib_detail->library_guid) : null;
    $ext = strtoupper(pathinfo((string) $lib_detail->docname, PATHINFO_EXTENSION));
    $downloadLabel = trim(strip_tags((string) optional($static_texts->get('dokumani-indir-metni'))->value)) ?: 'Dokümanı İndir';
    $backLabel = optional($static_texts->get('kutuphane-tum-dokumanlar'))->value ?: 'Tüm dokümanlar';
    // panelden yapıştırılan metinlerdeki boş satır paragrafları (<p><span><br></span></p>) fazladan boşluk yapmasın
    $bodyHtml = preg_replace('~<p\b[^>]*>(?:\s|&nbsp;|<br\s*/?>|</?span\b[^>]*>|</?b>|</?o:p>)*</p>~iu', '', (string) $lib_detail->long_desc);
@endphp

@section('content')
    <section class="c-page-hero c-hero c-lib-detail-hero">
        <div class="c-hero__glow c-hero__glow--1" aria-hidden="true"></div>
        <div class="c-hero__glow c-hero__glow--2" aria-hidden="true"></div>
        <div class="container">
            <div class="c-lib-detail-hero__grid{{ $lib_detail->image ? '' : ' is-single' }}">
                <div class="c-lib-detail-hero__text">
                    <nav class="c-breadcrumb" aria-label="breadcrumb" data-reveal="fade">
                        <div class="c-breadcrumb__item"><a href="/">Egeria</a> <span>/</span></div>
                        @if ($lib_category)
                            <div class="c-breadcrumb__item"><a href="{{ route('libraries') }}">{{ $libTitle }}</a> <span>/</span></div>
                            <div class="c-breadcrumb__item c-breadcrumb__item--last">
                                <a href="{{ route('lib_category', ['slug' => $lib_category->slug]) }}">{{ $lib_category->title }}</a>
                            </div>
                        @else
                            <div class="c-breadcrumb__item c-breadcrumb__item--last"><a href="{{ route('libraries') }}">{{ $libTitle }}</a></div>
                        @endif
                    </nav>
                    <div class="c-article-hero__meta c-lib-detail-hero__meta" data-reveal>
                        @if ($lib_category)
                            <a class="c-job-hero__chip" href="{{ route('lib_category', ['slug' => $lib_category->slug]) }}">{{ $lib_category->title }}</a>
                        @endif
                        @if ($ext)
                            <span class="c-job-hero__chip c-lib-detail-hero__type">{{ $ext }}</span>
                        @endif
                    </div>
                    <h1 class="c-article-hero__title" data-reveal>{{ $lib_detail->title }}</h1>
                    @if ($fileUrl)
                        <div class="c-lib-detail-hero__actions" data-reveal data-reveal-delay="0.15">
                            <a class="c-career-btn c-lib-detail-hero__btn" href="{{ $fileUrl }}" target="_blank" rel="noopener" download="{{ \Illuminate\Support\Str::slug($lib_detail->title) ?: 'dokuman' }}.{{ strtolower($ext) }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14" /></svg>
                                {{ $downloadLabel }}
                            </a>
                        </div>
                    @endif
                </div>
                @if ($lib_detail->image)
                    <figure class="c-lib-detail-hero__cover" data-reveal data-reveal-delay="0.1">
                        <img src="{{ asset('/storage/library/cover/' . $lib_detail->image) }}" alt="{{ $lib_detail->title }}">
                    </figure>
                @endif
            </div>
        </div>
    </section>

    <article class="c-article c-lib-detail">
        <div class="container">
            <div class="c-article__col">
                <div class="c-article__body c-prose">
                    @if (trim(strip_tags($bodyHtml)) !== '')
                        {!! $bodyHtml !!}
                    @else
                        <p>{{ $lib_detail->short_desc }}</p>
                    @endif
                </div>

                <div class="c-article__foot">
                    <a class="c-article__back" href="{{ route('libraries') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6" /></svg>
                        {{ $backLabel }}
                    </a>
                    @if ($fileUrl)
                        <a class="c-career-btn c-lib-detail__btn" href="{{ $fileUrl }}" target="_blank" rel="noopener" download="{{ \Illuminate\Support\Str::slug($lib_detail->title) ?: 'dokuman' }}.{{ strtolower($ext) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14" /></svg>
                            {{ $downloadLabel }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </article>

    @if ($other_libs->isNotEmpty())
        <section class="c-news-related">
            <div class="container">
                <h2 class="c-rich-heading" data-reveal>{{ optional($static_texts->get('haber-diger'))->value ?: 'Bunlar da ilginizi çekebilir' }}</h2>
                <div class="c-news-grid">
                    @foreach ($other_libs as $ol)
                        @include('frontend.module.library.card', ['lib' => $ol, 'cats' => $categories_by_slug, 'delay' => $loop->index * 0.08])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
