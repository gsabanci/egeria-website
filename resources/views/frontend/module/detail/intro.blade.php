{{-- Detay sayfası tanıtım metni. Değişken: $item --}}
@php $introTitle = trim((string) $item->second_title); @endphp

@if ($introTitle !== '' || trim(strip_tags((string) $item->second_title_subtitle)) !== '')
    <section id="icerik" class="c-page-intro">
        <div class="container">
            <div class="row">
                @if ($introTitle !== '')
                    <div class="col-lg-4">
                        <div class="c-page-intro__aside" data-reveal="left">
                            <span class="c-about__eyebrow">{{ $item->name }}</span>
                            <h2 class="c-page-intro__title">{{ $introTitle }}</h2>
                        </div>
                    </div>
                @endif
                <div class="{{ $introTitle !== '' ? 'col-lg-7 offset-lg-1' : 'col-lg-9' }}">
                    <div class="c-prose" data-reveal data-reveal-delay="0.1">
                        {!! $item->second_title_subtitle !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@else
    <span id="icerik"></span>
@endif
