{{--
    Sürüm zaman çizelgesi (başlıksız): tüm sürümler eskiden yeniye bir zaman çizgisinde; incelenen sürüm işaretli.
    Değişkenler: $timeline (eskiden yeniye), $current
--}}
@php
    $count = $timeline->count();
    $currentIndex = max(0, $timeline->search(function ($r) use ($current) { return $r->id === $current->id; }));
    $readMore = optional($static_texts->get('surum-oku'))->value ?: 'Yenilikleri inceleyin';
    $hereLabel = optional($static_texts->get('surum-bu-sayfa'))->value ?: $current->version;
@endphp

<section class="c-rtl">
    <div class="container">
        <ol class="c-rtl__track" data-reveal="fade"
            style="--rtl-n: {{ $count }}; --rtl-progress: {{ round(($currentIndex + 0.5) / $count, 4) }};">
            @foreach ($timeline as $i => $r)
                @php $isCurrent = $r->id === $current->id; @endphp
                <li class="c-rtl__item {{ $isCurrent ? 'is-current' : '' }} {{ $i > $currentIndex ? 'is-ahead' : '' }}"
                    @if ($isCurrent) aria-current="page" @endif>
                    <span class="c-rtl__date">{{ $r->release_label ?: ' ' }}</span>
                    <span class="c-rtl__node" aria-hidden="true"></span>

                    @if ($isCurrent)
                        <div class="c-rtl__card" data-reveal data-reveal-delay="{{ 0.15 + $i * 0.1 }}">
                    @else
                        <a href="{{ route('release_detail', $r->slug) }}" class="c-rtl__card" data-reveal data-reveal-delay="{{ 0.15 + $i * 0.1 }}">
                    @endif
                        <span class="c-rtl__thumb">
                            @include('frontend.module.release.visual', ['release' => $r])
                        </span>
                        <span class="c-rtl__body">
                            <span class="c-rtl__version">{{ $r->version }}</span>
                            @if ($r->summary)
                                <span class="c-rtl__text">{{ $r->summary }}</span>
                            @endif
                            @if ($isCurrent)
                                <span class="c-rtl__here">{{ $hereLabel }}</span>
                            @else
                                <span class="c-rtl__go">
                                    {{ $readMore }}
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                                </span>
                            @endif
                        </span>
                    @if ($isCurrent)
                        </div>
                    @else
                        </a>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</section>
