{{-- Sayaç şeridi: değerler Admin > Statik Metinler'deki sayac-N-deger / sayac-N-etiket anahtarlarından gelir --}}
@php
    $stats = collect(range(1, 4))->map(function ($n) use ($static_texts) {
        return [
            'value' => trim((string) optional($static_texts->get("sayac-{$n}-deger"))->value),
            'label' => trim((string) optional($static_texts->get("sayac-{$n}-etiket"))->value),
        ];
    })->filter(function ($s) {
        return $s['value'] !== '' && $s['label'] !== '';
    })->values();
@endphp

@if ($stats->isNotEmpty())
    <section class="c-stats">
        <div class="container">
            <div class="c-stats__grid" style="--stat-cols: {{ min($stats->count(), 4) }}">
                @foreach ($stats as $i => $stat)
                    <div class="c-stats__item" data-reveal data-reveal-delay="{{ number_format($i * 0.1, 1) }}">
                        <div class="c-stats__value" data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</div>
                        <div class="c-stats__label">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
