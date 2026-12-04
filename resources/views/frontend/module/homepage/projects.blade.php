<!-- projects section: kesintisiz kayan referans logoları -->
<section class="c-section c-section--dark c-section--md c-logos">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="c-title u-mg-b-30" data-reveal>
                    <h4
                        class="c-title__heading c-title__heading--font-medium c-title__heading--no-mg c-title__heading--white">
                        <a href="{{ route('references') }}"
                            style="text-decoration: underline !important; color: var(--color-green)">{{ optional($static_texts->get('diger-projeler-metin'))->value }}.</a>
                    </h4>
                </div>
            </div>
        </div>
    </div>

    @if ($references->isNotEmpty())
        {{-- Liste iki kez basılır; şerit yarısı kadar kayınca başa sarar ve kesintisiz görünür --}}
        <div class="c-marquee" data-reveal="fade" style="--marquee-duration: {{ max(40, $references->count() * 3) }}s">
            <div class="c-marquee__track">
                @foreach ([false, true] as $isCopy)
                    @foreach ($references as $r)
                        <div class="c-marquee__item" @if ($isCopy) aria-hidden="true" @endif>
                            <img src="{{ asset('/storage/reference_images/' . $r->logo) }}"
                                alt="{{ $isCopy ? '' : $r->name }}" loading="lazy" decoding="async">
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    @endif
</section>
