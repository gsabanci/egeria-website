{{-- Referans logoları: eşit hücreli ızgara, logolar gri tonlu; üzerine gelince renkli --}}
@if ($references->isNotEmpty())
    <section class="c-ref-logos">
        <div class="container">
            <ul class="c-ref-logos__grid" data-logo-fit>
                @foreach ($references as $ref)
                    <li class="c-ref-logos__item" data-reveal="fade" data-reveal-delay="{{ number_format(min($loop->index % 5, 4) * 0.05, 2) }}">
                        <img src="{{ asset('/storage/reference_images/' . $ref->logo) }}" alt="{{ $ref->name }}" title="{{ $ref->name }}" loading="lazy" decoding="async">
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
