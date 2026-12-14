{{--
    Haber kartı. Değişkenler: $n (News), $cats (nc_guid => NewsCategory), $delay (ops.)
--}}
@php
    $cat = $n->nc_guid ? $cats->get($n->nc_guid) : null;
    $img = $n->coverimage ?: ($n->image ?: 'logo.png');
@endphp
<article class="c-ncard" data-reveal data-reveal-delay="{{ $delay ?? 0 }}">
    <div class="c-ncard__media" style="--media: url('{{ asset('/storage/news_photos/' . rawurlencode($img)) }}')">
        <img src="{{ asset('/storage/news_photos/' . $img) }}" alt="" loading="lazy" decoding="async">
    </div>
    <div class="c-ncard__body">
        <div class="c-ncard__meta">
            @if ($cat)
                <span class="c-ncard__cat">{{ $cat->name }}</span>
                <span class="c-ncard__sep" aria-hidden="true"></span>
            @endif
            <time datetime="{{ optional($n->created_at)->toDateString() }}">{{ \App\Support\Dates::long($n->created_at) }}</time>
        </div>
        <h3 class="c-ncard__title">
            <a href="{{ route('news_detail', $n->slug) }}" class="c-ncard__link">{{ $n->title }}</a>
        </h3>
        @if ($n->short_desc)
            <p class="c-ncard__desc">{{ $n->short_desc }}</p>
        @endif
        <span class="c-ncard__arrow" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
        </span>
    </div>
</article>
