@extends('frontend.layouts.master')
@section('title', $page_title)

@section('content')
    <section class="c-page-hero c-hero c-release-hero">
        <div class="c-hero__glow c-hero__glow--1" aria-hidden="true"></div>
        <div class="c-hero__glow c-hero__glow--2" aria-hidden="true"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <nav class="c-breadcrumb" aria-label="breadcrumb" data-reveal="fade">
                        <div class="c-breadcrumb__item"><a href="/">Egeria</a> <span>/</span></div>
                        <div class="c-breadcrumb__item c-breadcrumb__item--last">{{ $page_title }}</div>
                    </nav>
                    <h1 class="c-page-hero__title" data-split>{{ $page_title }}</h1>
                    @php $intro = optional($static_texts->get('surumler-aciklama'))->value; @endphp
                    @if ($intro)
                        <p class="c-hero__desc c-page-hero__desc" data-reveal data-reveal-delay="0.45">{{ $intro }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="c-releases">
        <div class="container">
            <div class="c-release-grid">
                @forelse ($releases as $i => $release)
                    @include('frontend.module.release.card', ['release' => $release, 'delay' => min($i, 5) * 0.08])
                @empty
                    <p class="c-releases__empty">—</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
