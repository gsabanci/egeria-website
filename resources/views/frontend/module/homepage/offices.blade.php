{{-- Ofislerimiz: üç ofis eşit kartlarda; telefon, e-posta --}}
@php
    $lang = App::getLocale();
    $countryNames = [
        'TR' => ['tr' => 'Türkiye', 'en' => 'Türkiye', 'bg' => 'Турция'],
        'BG' => ['tr' => 'Bulgaristan', 'en' => 'Bulgaria', 'bg' => 'България'],
    ];
    $officeCount = $offices->count();
@endphp
<section class="c-home-off c-section--refs">
    <div class="container">
        <div class="c-home-off__head">
            <div data-reveal>
                <span class="c-about__eyebrow">{{ optional($static_texts->get('anasayfa-ofisler-etiket'))->value ?: 'Ofislerimiz' }}</span>
                <h2 class="c-rich-heading">{{ optional($ofis_baslik)->text }}</h2>
                @if (optional($ofis_alt_baslik)->text)
                    <p class="c-home-ind__desc">{{ $ofis_alt_baslik->text }}</p>
                @endif
            </div>
            <a class="c-article__back c-home-off__more" href="{{ route('contact') }}" data-reveal data-reveal-delay="0.1">
                {{ optional($static_texts->get('bize-ulasin'))->value ?: 'Bize Ulaşın' }}
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
            </a>
        </div>

        <ul class="c-home-off__grid" style="--off-cols: {{ max(1, min($officeCount, 3)) }}">
            @foreach ($offices as $o)
                @php
                    $iso = $o->country_iso;
                    $country = $countryNames[$iso][$lang] ?? $o->country_name;
                @endphp
                <li class="c-home-off__card" data-reveal data-reveal-delay="{{ number_format(($loop->index % 3) * 0.08, 2) }}">
                    <div class="c-home-off__top">
                        <span class="c-home-off__pin" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.1-7-11.5a7 7 0 0 1 14 0C19 14.9 12 21 12 21z" /><circle cx="12" cy="9.5" r="2.5" /></svg>
                        </span>
                        <span class="c-ncard__cat">{{ $country }}</span>
                    </div>
                    <h3 class="c-home-off__city">{{ $o->title }}</h3>
                    <p class="c-home-off__address">{!! nl2br(e(trim($o->address))) !!}</p>
                    <div class="c-home-off__links">
                        @if ($o->phone)
                            <a href="tel:{{ $o->tel_link }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z" /></svg>
                                {{ $o->formatted_phone }}
                            </a>
                        @endif
                        @if ($o->email)
                            <a href="mailto:{{ $o->email }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" /></svg>
                                {{ $o->email }}
                            </a>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
