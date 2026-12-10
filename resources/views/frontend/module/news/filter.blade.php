{{-- Kategori filtresi: yalnızca içeriği olan kategoriler, yatayda kaydırılabilir --}}
@if ($news_categories->isNotEmpty())
    <nav class="c-news-filter" aria-label="{{ optional($static_texts->get('kategoriler'))->value ?: 'Kategoriler' }}">
        <div class="container">
            <div class="c-news-filter__track">
                <a href="{{ route('news') }}" class="c-news-filter__pill{{ is_null($nc_guid) ? ' is-active' : '' }}"
                    @if (is_null($nc_guid)) aria-current="page" @endif>
                    {{ optional($static_texts->get('haber-tumu'))->value ?: 'Tümü' }}
                    <span class="c-news-filter__count">{{ $news_total }}</span>
                </a>
                @foreach ($news_categories as $nc)
                    <a href="{{ route('news_category', ['slug' => $nc->slug]) }}"
                        class="c-news-filter__pill{{ $nc_guid === $nc->nc_guid ? ' is-active' : '' }}"
                        @if ($nc_guid === $nc->nc_guid) aria-current="page" @endif>
                        {{ $nc->name }}
                        <span class="c-news-filter__count">{{ $nc->news_total }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </nav>
@endif
