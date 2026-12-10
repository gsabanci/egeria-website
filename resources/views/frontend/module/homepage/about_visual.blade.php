{{--
    Dekoratif yapay zekâ görseli: katmanlı sinir ağı, bağlantılarda akan sinyaller, dalga hâlinde yanan düğümler.
    Tamamen SVG + CSS (motion.css > "Yapay zekâ görseli"); harici görsel ya da kütüphane yok.
--}}
@php
    $width = 600;
    $height = 480;
    $layerSizes = [4, 6, 6, 4];
    $layerX = [95, 235, 365, 505];

    // Düğüm konumları: her katman dikeyde ortalanır
    $layers = [];
    foreach ($layerSizes as $li => $count) {
        $gap = 300 / max($count - 1, 1);
        $top = ($height - $gap * ($count - 1)) / 2;
        for ($ni = 0; $ni < $count; $ni++) {
            $layers[$li][] = ['x' => $layerX[$li], 'y' => round($top + $gap * $ni, 1)];
        }
    }

    // Ardışık katmanlar arasındaki tüm bağlantılar
    $edges = [];
    for ($li = 0; $li < count($layers) - 1; $li++) {
        foreach ($layers[$li] as $a => $from) {
            foreach ($layers[$li + 1] as $b => $to) {
                $edges[] = ['from' => $from, 'to' => $to, 'layer' => $li, 'key' => "$li-$a-$b"];
            }
        }
    }

    // Sinyal akan bağlantılar (sabit seçim: her yüklemede aynı görünüm)
    $signalKeys = ['0-0-1', '0-1-3', '0-2-2', '0-3-5', '0-1-0', '1-1-2', '1-3-4', '1-0-0', '1-4-1', '1-5-5', '1-2-3',
        '2-2-1', '2-4-3', '2-0-0', '2-3-2', '2-5-3', '2-1-1'];
    $signalColors = ['#33ff94', '#72c9f8', '#c77dff'];
@endphp

<div class="c-ai-visual" aria-hidden="true">
    <div class="c-ai-visual__grid"></div>

    <svg class="c-ai-visual__svg" viewBox="0 0 {{ $width }} {{ $height }}" preserveAspectRatio="xMidYMid meet">
        <defs>
            <radialGradient id="aiNodeGlow">
                <stop offset="0%" stop-color="#ffffff" stop-opacity=".95" />
                <stop offset="45%" stop-color="#72c9f8" stop-opacity=".55" />
                <stop offset="100%" stop-color="#8316b6" stop-opacity="0" />
            </radialGradient>
        </defs>

        {{-- bağlantılar --}}
        <g class="c-ai-visual__edges">
            @foreach ($edges as $e)
                <line x1="{{ $e['from']['x'] }}" y1="{{ $e['from']['y'] }}" x2="{{ $e['to']['x'] }}" y2="{{ $e['to']['y'] }}" />
            @endforeach
        </g>

        {{-- akan sinyaller --}}
        <g class="c-ai-visual__signals">
            @foreach ($edges as $e)
                @php $si = array_search($e['key'], $signalKeys, true); @endphp
                @if ($si !== false)
                    <line x1="{{ $e['from']['x'] }}" y1="{{ $e['from']['y'] }}" x2="{{ $e['to']['x'] }}" y2="{{ $e['to']['y'] }}"
                        pathLength="100" stroke="{{ $signalColors[$si % 3] }}"
                        style="--delay: {{ number_format($e['layer'] * 0.55 + ($si % 5) * 0.37, 2) }}s; --dur: {{ number_format(2.6 + ($si % 4) * 0.35, 2) }}s" />
                @endif
            @endforeach
        </g>

        {{-- düğümler: soldan sağa dalga hâlinde yanar --}}
        <g class="c-ai-visual__nodes">
            @foreach ($layers as $li => $nodes)
                @foreach ($nodes as $ni => $n)
                    <g class="c-ai-visual__node" style="--delay: {{ number_format($li * 0.45 + $ni * 0.08, 2) }}s">
                        <circle class="c-ai-visual__halo" cx="{{ $n['x'] }}" cy="{{ $n['y'] }}" r="22" fill="url(#aiNodeGlow)" />
                        <circle class="c-ai-visual__dot" cx="{{ $n['x'] }}" cy="{{ $n['y'] }}" r="7" />
                    </g>
                @endforeach
            @endforeach
        </g>
    </svg>
</div>
