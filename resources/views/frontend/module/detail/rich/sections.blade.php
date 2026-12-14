{{--
    Çözüm/sektör sayfasının bölümlü düzeni (IFS sayfa yapısından esinlenildi).
    İçerik: $item->sections (JSON). Değişkenler: $item, $linked_services
--}}
@php
    $s = $item->sections;
    $arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>';
@endphp

{{-- Giriş paragrafı --}}
<section id="icerik" class="c-rich-lead">
    <div class="container">
        @if (!empty($s['lead']))
            <p class="c-rich-lead__text" data-reveal>{{ $s['lead'] }}</p>
        @endif
    </div>
</section>

{{-- Nasıl çalışır? (katmanlı mimari) --}}
@if (!empty($s['how']['layers']))
    @include('frontend.module.detail.rich.how', ['how' => $s['how'], 'item' => $item])
@endif

{{-- Yetenek kartları --}}
@if (!empty($s['capabilities']['items']))
    @include('frontend.module.detail.rich.capabilities', ['caps' => $s['capabilities']])
@endif

{{-- Neden ...? (açılır maddeler) --}}
@if (!empty($s['why']['items']))
    <section class="c-rich-why">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <h2 class="c-rich-why__title" data-reveal="left">{{ $s['why']['title'] ?? '' }}</h2>
                </div>
                <div class="col-lg-7">
                    <div class="c-rich-why__list" data-reveal data-reveal-delay="0.1">
                        @foreach ($s['why']['items'] as $i => $w)
                            <details class="c-why-item" name="why-{{ $item->id }}" @if ($i === 0) open @endif>
                                <summary class="c-why-item__head">
                                    <span class="c-why-item__icon" aria-hidden="true"></span>
                                    <span class="c-why-item__title">{{ $w['title'] }}</span>
                                </summary>
                                <div class="c-why-item__body">{{ $w['text'] }}</div>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

{{-- Yetenekler slaytı --}}
@if (!empty($s['features']['items']))
    <section class="c-rich-features">
        <div class="container">
            <h2 class="c-rich-heading text-center" data-reveal>{{ $s['features']['title'] ?? '' }}</h2>

            <div class="c-fslider" data-fslider data-reveal data-reveal-delay="0.1" aria-roledescription="carousel">
                <div class="c-fslider__viewport">
                    @foreach ($s['features']['items'] as $i => $f)
                        @php
                            $svc = isset($f['service']) ? ($linked_services[$f['service']] ?? null) : null;
                            $img = $svc && $svc->image ? asset('/storage/industry_photos/' . $svc->image) : null;
                        @endphp
                        <div class="c-fslider__slide {{ $i === 0 ? 'is-active' : '' }}" role="group"
                            aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ count($s['features']['items']) }}"
                            @if ($i !== 0) aria-hidden="true" @endif>
                            @if ($img)
                                <img class="c-fslider__img" src="{{ $img }}" alt="" loading="lazy">
                            @endif
                            <div class="c-fslider__card">
                                <h3 class="c-fslider__title">{{ $f['title'] }}</h3>
                                <p class="c-fslider__text">{{ $f['text'] }}</p>
                                @if ($svc)
                                    <a class="c-rich-btn" href="{{ route('service_detail', ['slug' => $svc->slug]) }}"
                                        @if ($i !== 0) tabindex="-1" @endif>
                                        {{ $s['features']['link_text'] ?? $svc->name }} {!! $arrow !!}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if (count($s['features']['items']) > 1)
                    <div class="c-fslider__controls">
                        <button type="button" class="c-fslider__play" data-fslider-play aria-label="Durdur / oynat">
                            <span class="c-fslider__icon-pause" aria-hidden="true"></span>
                        </button>
                        <div class="c-fslider__dots">
                            @foreach ($s['features']['items'] as $i => $f)
                                <button type="button" class="c-fslider__dot {{ $i === 0 ? 'is-active' : '' }}"
                                    data-fslider-dot="{{ $i }}" aria-label="{{ $f['title'] }}"></button>
                            @endforeach
                        </div>
                        <div class="c-fslider__arrows">
                            <button type="button" class="c-fslider__arrow" data-fslider-prev aria-label="Önceki">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6" /></svg>
                            </button>
                            <button type="button" class="c-fslider__arrow" data-fslider-next aria-label="Sonraki">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif

{{-- Yenilikler (panelden yönetilir) --}}
@include('frontend.module.detail.whats_new', ['item' => $item])

{{-- Sektör kartları --}}
@include('frontend.module.detail.related', [
    'linkText' => optional($static_texts->get('daha-fazla-metin'))->value,
])
