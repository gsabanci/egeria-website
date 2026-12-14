{{--
    "Nasıl çalışır?": katmanlı mimari şeması. Veri alttan üste akar; katmana tıklanınca açıklaması gösterilir.
    İçerik: $how = sections['how'] (title, intro, rail, layers[{title,text,tags[]}], outcome{title,text})
--}}
@php
    $layers = array_values($how['layers'] ?? []);
    $uid = 'how-' . $item->id;
@endphp

<section class="c-how" data-how>
    <div class="container">
        <div class="c-how__grid">
            <div class="c-how__head">
                <h2 class="c-how__title" data-reveal>{{ $how['title'] ?? '' }}</h2>
                @if (!empty($how['intro']))
                    <p class="c-how__intro" data-reveal data-reveal-delay="0.1">{{ $how['intro'] }}</p>
                @endif
            </div>

            <div class="c-how__diagram" data-reveal="zoom" data-reveal-delay="0.15">
                @if (!empty($how['rail']))
                    <span class="c-how__rail" aria-hidden="true"><span>{{ $how['rail'] }}</span></span>
                @endif
                {{-- DOM sırası alttan üste: veri katmanı önce okunur, görselde en altta durur --}}
                <div class="c-how__layers">
                    @foreach ($layers as $i => $layer)
                        @if ($i > 0)
                            <span class="c-how__flow" aria-hidden="true"><i></i><i></i><i></i></span>
                        @endif
                        <button type="button" class="c-how__layer {{ $i === 0 ? 'is-active' : '' }}"
                            data-how-layer="{{ $i }}" aria-controls="{{ $uid }}-{{ $i }}"
                            aria-pressed="{{ $i === 0 ? 'true' : 'false' }}">
                            <span class="c-how__num">{{ sprintf('%02d', $i + 1) }}</span>
                            <span class="c-how__name">{{ $layer['title'] }}</span>
                            @if (!empty($layer['tags']))
                                <span class="c-how__tags">
                                    @foreach ($layer['tags'] as $tag)
                                        <span class="c-how__tag">{{ $tag }}</span>
                                    @endforeach
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="c-how__panels" data-reveal data-reveal-delay="0.2">
                @foreach ($layers as $i => $layer)
                    <div class="c-how__panel {{ $i === 0 ? 'is-active' : '' }}" id="{{ $uid }}-{{ $i }}"
                        data-how-panel="{{ $i }}" @if ($i !== 0) hidden @endif>
                        <span class="c-how__panel-num">{{ sprintf('%02d', $i + 1) }} / {{ sprintf('%02d', count($layers)) }}</span>
                        <h3 class="c-how__panel-title">{{ $layer['title'] }}</h3>
                        <p class="c-how__panel-text">{{ $layer['text'] }}</p>
                    </div>
                @endforeach
                @if (count($layers) > 1)
                    <div class="c-how__progress" aria-hidden="true">
                        @foreach ($layers as $i => $layer)
                            <span class="{{ $i === 0 ? 'is-active' : '' }}" data-how-bar="{{ $i }}"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @if (!empty($how['outcome']['title']))
            <div class="c-how__outcome" data-reveal data-reveal-delay="0.1">
                <span class="c-how__outcome-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7" /><path d="M21 4v5h-5" /><path d="M8.5 12.5l2.5 2.5 4.5-5" /></svg>
                </span>
                <div>
                    <h3 class="c-how__outcome-title">{{ $how['outcome']['title'] }}</h3>
                    @if (!empty($how['outcome']['text']))
                        <p class="c-how__outcome-text">{{ $how['outcome']['text'] }}</p>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>
