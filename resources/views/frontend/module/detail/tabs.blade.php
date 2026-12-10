{{-- Detay sayfası sekmeli içerik. Değişken: $item (content ilişkisi yüklü) --}}
@if (count($item->content) > 0)
    <section class="c-page-tabs">
        <div class="container">
            @if (trim((string) $item->content_area_title) !== '')
                <h2 class="c-page-tabs__title" data-reveal>{{ $item->content_area_title }}</h2>
            @endif

            <div class="c-vertical-tab" data-reveal data-reveal-delay="0.1">
                <div class="nav flex-column c-vertical-tab__pill-wrapper" role="tablist" aria-orientation="vertical">
                    @foreach ($item->content as $key => $c)
                        <a class="nav-link c-vertical-tab__pill {{ $key == 0 ? 'active' : '' }}"
                            id="tab_{{ $c->content_guid }}" data-toggle="pill" href="#pills_{{ $c->content_guid }}"
                            role="tab" aria-controls="pills_{{ $c->content_guid }}"
                            aria-selected="{{ $key == 0 ? 'true' : 'false' }}">{{ $c->content_title }}</a>
                    @endforeach
                </div>

                <div class="tab-content c-vertical-tab__content-wrapper">
                    @foreach ($item->content as $key => $c)
                        <div class="tab-pane c-vertical-tab__content fade {{ $key == 0 ? 'show active' : '' }}"
                            id="pills_{{ $c->content_guid }}" role="tabpanel" aria-labelledby="tab_{{ $c->content_guid }}">
                            <div class="c-vertical-tab__content-inner">
                                {!! $c->content !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
