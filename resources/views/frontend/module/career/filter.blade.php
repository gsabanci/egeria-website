{{-- Kategori filtresi: haberler sayfasındaki çubukla aynı; yalnızca ilanı olan kategoriler --}}
@if ($jobs_total > 0 && $job_categories->count() > 1)
    <nav class="c-news-filter" aria-label="{{ optional($static_texts->get('kategoriler'))->value ?: 'Kategoriler' }}">
        <div class="container">
            <div class="c-news-filter__track">
                <a href="{{ route('career') }}" class="c-news-filter__pill{{ is_null($jc_guid) ? ' is-active' : '' }}"
                    @if (is_null($jc_guid)) aria-current="page" @endif>
                    {{ optional($static_texts->get('tum-ilanlar'))->value ?: 'Tüm İlanlar' }}
                    <span class="c-news-filter__count">{{ $jobs_total }}</span>
                </a>
                @foreach ($job_categories as $jc)
                    <a href="{{ route('filter', $jc->slug) }}"
                        class="c-news-filter__pill{{ $jc_guid === $jc->jc_guid ? ' is-active' : '' }}"
                        @if ($jc_guid === $jc->jc_guid) aria-current="page" @endif>
                        {{ $jc->name }}
                        <span class="c-news-filter__count">{{ $jc->jobs_total }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </nav>
@endif
