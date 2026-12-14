@extends('frontend.layouts.master')
@section('title', $page_title)

@section('content')
    @php
        $listTitle = optional($static_texts->get('surumler-baslik'))->value ?: 'IFS Cloud';
        $groups = $release->highlightsByArea();
    @endphp

    <section class="c-page-hero c-hero c-release-hero">
        <div class="c-hero__glow c-hero__glow--1" aria-hidden="true"></div>
        <div class="c-hero__glow c-hero__glow--2" aria-hidden="true"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <nav class="c-breadcrumb" aria-label="breadcrumb" data-reveal="fade">
                        <div class="c-breadcrumb__item"><a href="/">Egeria</a> <span>/</span></div>
                        <div class="c-breadcrumb__item"><a href="{{ route('releases') }}">{{ $listTitle }}</a> <span>/</span></div>
                        <div class="c-breadcrumb__item c-breadcrumb__item--last">{{ $release->version }}</div>
                    </nav>
                    <div class="c-whats-new__meta" data-reveal="fade" data-reveal-delay="0.1">
                        <span class="c-whats-new__version">{{ $release->version }}</span>
                        @if ($release->release_label)
                            <span class="c-release-hero__date">{{ $release->release_label }}</span>
                        @endif
                    </div>
                    <h1 class="c-page-hero__title" data-split>{{ $release->title }}</h1>
                    @if ($release->summary)
                        <p class="c-hero__desc c-page-hero__desc" data-reveal data-reveal-delay="0.45">{{ $release->summary }}</p>
                    @endif
                    <div class="c-hero__actions" data-reveal data-reveal-delay="0.6">
                        <a href="#modalComponent" class="c-hero__btn c-hero__btn--primary" data-toggle="modal"
                            data-target="#modalComponent">
                            {{ $menuCategories['demo-talep-et'] ?? 'Demo' }}
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                        @if ($release->factsheet_url)
                            <a href="{{ $release->factsheet_url }}" class="c-hero__btn c-hero__btn--ghost" target="_blank" rel="noopener">
                                {{ optional($static_texts->get('surum-bulten'))->value ?: 'IFS' }}
                            </a>
                        @endif
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="c-page-hero__visual" data-reveal="zoom" data-reveal-delay="0.25">
                        <div class="c-page-hero__frame c-release-hero__frame">
                            @include('frontend.module.release.visual', ['release' => $release, 'eager' => true])
                        </div>
                        <span class="c-page-hero__chip" aria-hidden="true">IFS Cloud {{ $release->version }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($release->intro)
        <section class="c-rich-lead c-release-intro" id="icerik">
            <div class="container">
                <p class="c-rich-lead__text" data-reveal>{!! nl2br(e($release->intro)) !!}</p>
            </div>
        </section>
    @endif

    @if (!empty($groups))
        <section class="c-release-highlights">
            <div class="container">
                <h2 class="c-rich-heading" data-reveal>{{ optional($static_texts->get('surum-one-cikanlar'))->value ?: $release->version }}</h2>
                @foreach ($groups as $area => $items)
                    <div class="c-release-area">
                        @if ($area !== '')
                            <h3 class="c-release-area__title" data-reveal>{{ $area }}</h3>
                        @endif
                        <div class="c-release-area__grid">
                            @foreach ($items as $j => $h)
                                <article class="c-release-item" data-reveal data-reveal-delay="{{ min($j, 4) * 0.08 }}">
                                    <h4 class="c-release-item__title">{{ $h['title'] ?? '' }}</h4>
                                    @if (!empty($h['text']))
                                        <p class="c-release-item__text">{{ $h['text'] }}</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($timeline->count() > 1)
        @include('frontend.module.release.timeline', ['current' => $release, 'timeline' => $timeline])
    @endif
@endsection
