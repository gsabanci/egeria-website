{{-- "Yenilikler" kartı (Admin > Çözümler > Detay > Yenilikler). Değişken: $item --}}
@php $wn = $item->sections['whats_new'] ?? null; @endphp

@if (!empty($wn['is_active']) && (!empty($wn['title']) || !empty($wn['text'])))
    @php
        $wnUrl = $wn['button_url'] ?? null;
        $wnExternal = $wnUrl && preg_match('#^https?://#i', $wnUrl) && !\Illuminate\Support\Str::startsWith($wnUrl, url("/"));
        // kendi görseli yoksa aynı sürümün (Admin > IFS Cloud Sürümleri) görseli kullanılır
        $wnImage = $wn['image'] ?? null;
        if (empty($wnImage) && !empty($wn['version'])) {
            $wnImage = \App\Models\Release::active()->where('lang_code', app()->getLocale())
                ->where('version', $wn['version'])->whereNotNull('image')->value('image');
        }
    @endphp
    <section class="c-whats-new">
        <div class="container">
            @if (!empty($wn['heading']))
                <h2 class="c-whats-new__heading" data-reveal>{{ $wn['heading'] }}</h2>
            @endif
            <div class="c-whats-new__card" data-reveal data-reveal-delay="0.1">
                <div class="c-whats-new__media {{ empty($wnImage) ? 'is-placeholder' : '' }}">
                    @if (!empty($wnImage))
                        <img src="{{ asset('storage/industry_photos/' . $wnImage) }}" alt="" loading="lazy">
                    @else
                        <span class="c-whats-new__orb c-whats-new__orb--1" aria-hidden="true"></span>
                        <span class="c-whats-new__orb c-whats-new__orb--2" aria-hidden="true"></span>
                        <span class="c-whats-new__rings" aria-hidden="true"></span>
                        @if (!empty($wn['version']))
                            <span class="c-whats-new__big" aria-hidden="true">{{ $wn['version'] }}</span>
                        @endif
                    @endif
                </div>
                <div class="c-whats-new__body">
                    @if (!empty($wn['version']) || !empty($wn['release_label']))
                        <div class="c-whats-new__meta">
                            @if (!empty($wn['version']))
                                <span class="c-whats-new__version">{{ $wn['version'] }}</span>
                            @endif
                            @if (!empty($wn['release_label']))
                                <span class="c-whats-new__date">{{ $wn['release_label'] }}</span>
                            @endif
                        </div>
                    @endif
                    @if (!empty($wn['title']))
                        <h3 class="c-whats-new__title">{{ $wn['title'] }}</h3>
                    @endif
                    @if (!empty($wn['text']))
                        <p class="c-whats-new__text">{!! nl2br(e($wn['text'])) !!}</p>
                    @endif
                    @if (!empty($wn['highlights']))
                        <ul class="c-whats-new__list">
                            @foreach ($wn['highlights'] as $h)
                                <li>{{ $h }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($wnUrl && !empty($wn['button_text']))
                        <a class="c-rich-btn" href="{{ $wnUrl }}" @if ($wnExternal) target="_blank" rel="noopener" @endif>
                            {{ $wn['button_text'] }}
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
