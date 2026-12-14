{{-- İlan listesi; ilan yoksa boş durum. Genel başvuru ilanı aktifse altta ayrı bant olarak gösterilir. --}}
@php
    $allOffices = optional($static_texts->get('kariyer-tum-ofisler'))->value ?: 'Tüm ofisler';
    $officeText = function ($j) use ($office_count, $allOffices) {
        $names = $j->offices->map(function ($o) { return optional($o->office)->title; })->filter()->values();
        if ($names->isEmpty()) return null;
        return ($office_count > 1 && $names->count() >= $office_count) ? $allOffices : $names->implode(', ');
    };
@endphp
<section class="c-careers{{ $jobs_total > 0 && $job_categories->count() > 1 ? ' c-careers--filtered' : '' }}">
    <div class="container">
        @if ($jobs->isNotEmpty())
            <div class="c-job-grid">
                @foreach ($jobs as $j)
                    @php
                        $cat = $categories_by_guid->get($j->jc_guid);
                        $where = $officeText($j);
                    @endphp
                    <article class="c-job" data-reveal data-reveal-delay="{{ number_format(($loop->index % 3) * 0.08, 2) }}">
                        <div class="c-job__meta">
                            @if ($cat)
                                <span class="c-ncard__cat">{{ $cat->name }}</span>
                            @endif
                            @if ($where)
                                <span class="c-job__place">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z" /><circle cx="12" cy="9.5" r="2.5" /></svg>
                                    {{ $where }}
                                </span>
                            @endif
                        </div>
                        <h2 class="c-job__title">
                            <a href="{{ route('job_detail', $j->slug) }}" class="c-job__link">{{ $j->title }}</a>
                        </h2>
                        @if ($j->short_desc)
                            <p class="c-job__desc">{{ $j->short_desc }}</p>
                        @endif
                        <div class="c-job__foot">
                            <span class="c-job__cta">
                                {{ optional($static_texts->get('ilan-detayi'))->value ?: 'İlan Detayı' }}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                            </span>
                            @if ($j->linkedin || $j->kariyernet)
                                <span class="c-job__ext">
                                    @if ($j->linkedin)
                                        <a href="{{ $j->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn">
                                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.5h4v11H3zM9.5 9.5h3.8v1.6h.06c.53-1 1.83-2.06 3.77-2.06 4.03 0 4.77 2.65 4.77 6.1v5.36h-4v-4.75c0-1.13-.02-2.6-1.58-2.6-1.59 0-1.83 1.24-1.83 2.52v4.83h-4z"/></svg>
                                        </a>
                                    @endif
                                    @if ($j->kariyernet)
                                        <a href="{{ $j->kariyernet }}" target="_blank" rel="noopener" aria-label="Kariyer.net" class="c-job__kn">kariyer.net</a>
                                    @endif
                                </span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="c-career-empty" data-reveal>
                <span class="c-career-empty__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2" /><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" /><path d="M3 13h18" /></svg>
                </span>
                <h2 class="c-career-empty__title">{{ optional($static_texts->get('kariyer-ilan-yok-baslik'))->value ?: 'Şu an açık pozisyonumuz bulunmuyor' }}</h2>
                @if ($linkedin_url)
                    <p class="c-career-empty__text">{{ optional($static_texts->get('kariyer-ilan-yok-metin'))->value }}</p>
                    <a href="{{ $linkedin_url }}" target="_blank" rel="noopener" class="c-career-btn c-career-btn--ghost">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.5h4v11H3zM9.5 9.5h3.8v1.6h.06c.53-1 1.83-2.06 3.77-2.06 4.03 0 4.77 2.65 4.77 6.1v5.36h-4v-4.75c0-1.13-.02-2.6-1.58-2.6-1.59 0-1.83 1.24-1.83 2.52v4.83h-4z"/></svg>
                        {{ optional($static_texts->get('kariyer-linkedin'))->value ?: 'LinkedIn' }}
                    </a>
                @endif
            </div>
        @endif

        @if ($general_job)
            <div class="c-career-general" data-reveal>
                <div>
                    <h2 class="c-career-general__title">{{ optional($static_texts->get('kariyer-genel-baslik'))->value }}</h2>
                    <p class="c-career-general__text">{{ optional($static_texts->get('kariyer-genel-metin'))->value }}</p>
                </div>
                <a href="{{ route('job_detail', $general_job->slug) }}" class="c-career-btn">
                    {{ optional($static_texts->get('kariyer-genel-buton'))->value ?: $general_job->title }}
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                </a>
            </div>
        @endif
    </div>
</section>
