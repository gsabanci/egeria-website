@extends('frontend.layouts.master')
@section('title', $page_title)

@section('content')
    @include('frontend.module.corporate.title')

    @if ($show_stats)
        @include('frontend.module.homepage.stats')
    @endif

    {{-- Kurumsal sayfalar arasında geçiş: haberler sayfasındaki filtre çubuğuyla aynı --}}
    @if (!$show_stats && $corporates->count() > 1)
        <nav class="c-news-filter" aria-label="{{ optional($static_texts->get('kurumsal'))->value ?: 'Kurumsal' }}">
            <div class="container">
                <div class="c-news-filter__track">
                    @foreach ($corporates as $c)
                        @php $active = $c->slug === $corporate_detail->slug; @endphp
                        <a href="{{ route('corporate_detail', ['slug' => $c->slug]) }}" class="c-news-filter__pill{{ $active ? ' is-active' : '' }}"
                            @if ($active) aria-current="page" @endif>{{ $c->title }}</a>
                    @endforeach
                </div>
            </div>
        </nav>
    @endif

    <article class="c-corp">
        <div class="container">
            <div class="c-corp__layout{{ $corporate_detail->image ? ' has-image' : '' }}">
                <div class="c-corp__main">
                    @if ($show_stats && $corporates->count() > 1)
                        <nav class="c-corp__tabs" aria-label="{{ optional($static_texts->get('kurumsal'))->value ?: 'Kurumsal' }}">
                            @foreach ($corporates as $c)
                                @php $active = $c->slug === $corporate_detail->slug; @endphp
                                <a href="{{ route('corporate_detail', ['slug' => $c->slug]) }}" class="c-news-filter__pill{{ $active ? ' is-active' : '' }}"
                                    @if ($active) aria-current="page" @endif>{{ $c->title }}</a>
                            @endforeach
                        </nav>
                    @endif

                    <div class="c-corp__body c-article__body c-prose" data-reveal>
                        {!! $corporate_detail->content !!}
                    </div>

                    @if (!empty($corporate_detail->docname))
                        <a class="c-career-btn c-corp__doc" href="{{ asset('storage/corporate/file/' . rawurlencode($corporate_detail->docname)) }}" target="_blank" rel="noopener" download>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14" /></svg>
                            {{ trim(strip_tags((string) optional($static_texts->get('dokumani-indir-metni'))->value)) ?: 'Dokümanı İndir' }}
                        </a>
                    @endif
                </div>

                @if ($corporate_detail->image)
                    <figure class="c-corp__figure" data-reveal data-reveal-delay="0.1">
                        <img src="{{ asset('storage/corporate/cover/' . $corporate_detail->image) }}" alt="{{ $corporate_detail->title }}">
                    </figure>
                @endif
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
