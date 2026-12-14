{{-- Sürüm kartı. Değişkenler: $release, $delay (ops.) --}}
<a href="{{ route('release_detail', $release->slug) }}" class="c-release-card" data-reveal
    data-reveal-delay="{{ $delay ?? 0 }}">
    <span class="c-release-card__media">
        @include('frontend.module.release.visual', ['release' => $release])
    </span>
    <span class="c-release-card__body">
        <span class="c-release-card__meta">
            <span class="c-whats-new__version">{{ $release->version }}</span>
            @if ($release->release_label)
                <span class="c-whats-new__date">{{ $release->release_label }}</span>
            @endif
        </span>
        <span class="c-release-card__title">{{ $release->title }}</span>
        @if ($release->summary)
            <span class="c-release-card__text">{{ $release->summary }}</span>
        @endif
        <span class="c-release-card__link">
            {{ optional($static_texts->get('surum-oku'))->value ?: 'Yenilikleri inceleyin' }}
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
        </span>
    </span>
</a>
