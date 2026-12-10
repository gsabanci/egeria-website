{{--
    Sektör ızgarası (site genelinde ortak). Değişkenler:
    $all_industries (paylaşılan), $exclude (ops. gösterilmeyecek sektör slug'ı), $variant (ops. 'home' = 3 sütun, ferah)
--}}
@php
    $list = isset($exclude) && $exclude ? $all_industries->where('slug', '!=', $exclude) : $all_industries;
    $variant = $variant ?? null;
@endphp
@if ($list->isNotEmpty())
    <ul class="c-corp-ind__grid{{ $variant ? ' c-corp-ind__grid--' . $variant : '' }}">
        @foreach ($list as $i)
            <li class="c-corp-ind__item" data-reveal data-reveal-delay="{{ ($loop->index % 3) * 0.06 }}">
                <span class="c-corp-ind__icon" aria-hidden="true"
                    style="--icon: url('{{ asset('frontend/assets/images/' . $i->icon . '.svg') }}')"></span>
                <div class="c-corp-ind__text">
                    <h3 class="c-corp-ind__name">
                        <a href="{{ route('industry_detail', ['slug' => $i->slug]) }}">{{ $i->name }}</a>
                    </h3>
                    @if ($i->first_title_subtitle)
                        <p class="c-corp-ind__desc">{{ $i->first_title_subtitle }}</p>
                    @endif
                </div>
                <span class="c-corp-ind__arrow" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                </span>
            </li>
        @endforeach
    </ul>
@endif
