{{-- Kategori filtresi: haberler sayfasındaki çubukla aynı; yalnızca dokümanı olan kategoriler --}}
@if ($libs_total > 0 && $lib_categories->count() > 1)
    <nav class="c-news-filter" aria-label="{{ optional($static_texts->get('kategoriler'))->value ?: 'Kategoriler' }}">
        <div class="container">
            <div class="c-news-filter__track">
                <a href="{{ route('libraries') }}" class="c-news-filter__pill{{ is_null($library_category_guid) ? ' is-active' : '' }}"
                    @if (is_null($library_category_guid)) aria-current="page" @endif>
                    {{ optional($static_texts->get('haber-tumu'))->value ?: 'Tümü' }}
                    <span class="c-news-filter__count">{{ $libs_total }}</span>
                </a>
                @foreach ($lib_categories as $lc)
                    @php $active = $library_category_guid === $lc->library_category_guid; @endphp
                    <a href="{{ route('lib_category', $lc->slug) }}" class="c-news-filter__pill{{ $active ? ' is-active' : '' }}"
                        @if ($active) aria-current="page" @endif>
                        {{ $lc->title }}
                        <span class="c-news-filter__count">{{ $lc->libs_total }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </nav>
@endif
