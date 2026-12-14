{{-- Sektörler: tüm sektörler tek bakışta, site genelindeki sektör ızgarasıyla aynı --}}
<section class="c-home-ind">
    <div class="container">
        <div class="c-home-ind__head" data-reveal>
            <span class="c-about__eyebrow">{{ optional($static_texts->get('anasayfa-sektorler-etiket'))->value ?: 'Sektörler' }}</span>
            <h2 class="c-rich-heading">{{ optional($static_texts->get('anasayfa-sektorler-baslik'))->value ?: 'Sektörünüze özel IFS çözümleri' }}</h2>
            @php $indDesc = trim(strip_tags((string) optional($static_texts->get('anasayfa-sektorler-metin'))->value)) ?: trim(strip_tags((string) optional($alt_baslik)->text)); @endphp
            @if ($indDesc !== '')
                <p class="c-home-ind__desc">{{ $indDesc }}</p>
            @endif
        </div>
        @include('frontend.module.global.industries', ['variant' => 'home'])
    </div>
</section>
