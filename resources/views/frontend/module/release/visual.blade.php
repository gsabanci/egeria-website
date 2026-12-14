{{-- Sürüm görseli: yüklenmiş görsel ya da sürüm adını taşıyan hareketli marka zemini. Değişkenler: $release, $eager (ops.) --}}
@if (!empty($release->image))
    <img src="{{ asset('storage/industry_photos/' . $release->image) }}" alt="{{ $release->title }}"
        @if (empty($eager)) loading="lazy" @else fetchpriority="high" @endif>
@else
    <span class="c-release-art" aria-hidden="true">
        <span class="c-release-art__orb c-release-art__orb--1"></span>
        <span class="c-release-art__orb c-release-art__orb--2"></span>
        <span class="c-release-art__grid"></span>
        <span class="c-release-art__rings"></span>
        <span class="c-release-art__brand">IFS Cloud</span>
        <span class="c-release-art__version">{{ $release->version }}</span>
    </span>
@endif
