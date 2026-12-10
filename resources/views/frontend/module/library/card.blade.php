{{--
    Doküman kartı. Değişkenler: $lib (Library), $cats (slug => LibraryCategory), $delay (ops.)
--}}
@php
    $cat = $cats->get($lib->library_category_slug);
    $ext = strtoupper(pathinfo((string) $lib->docname, PATHINFO_EXTENSION));
@endphp
<article class="c-ncard c-lcard" data-reveal data-reveal-delay="{{ $delay ?? 0 }}">
    <div class="c-ncard__media c-lcard__media">
        @if ($lib->image)
            <img src="{{ asset('/storage/library/cover/' . $lib->image) }}" alt="" loading="lazy" decoding="async">
        @else
            <img src="{{ asset('/storage/news_photos/logo.png') }}" alt="" loading="lazy" decoding="async">
        @endif
    </div>
    <div class="c-ncard__body">
        <div class="c-ncard__meta">
            @if ($cat)
                <span class="c-ncard__cat">{{ $cat->title }}</span>
            @endif
            @if ($ext)
                <span class="c-lcard__type">{{ $ext }}</span>
            @endif
        </div>
        <h3 class="c-ncard__title">
            <a href="{{ route('lib_detail', $lib->slug) }}" class="c-ncard__link">{{ $lib->title }}</a>
        </h3>
        @if ($lib->short_desc)
            <p class="c-ncard__desc">{{ $lib->short_desc }}</p>
        @endif
        <span class="c-ncard__arrow" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
        </span>
    </div>
</article>
