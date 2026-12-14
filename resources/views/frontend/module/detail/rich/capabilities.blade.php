{{--
    Yetenek kartları. İçerik: $caps = sections['capabilities'] (title, example_label, items[{icon,title,text,example}])
    icon: content | recommend | knowledge | anomaly | optimize | forecast (tanımsızsa genel simge)
--}}
@php
    $icons = [
        'content' => '<path d="M12 20h9" /><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z" />',
        'recommend' => '<path d="M9 18h6" /><path d="M10 22h4" /><path d="M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.3 1 2.3h6c0-1 .4-1.8 1-2.3A7 7 0 0 0 12 2z" />',
        'knowledge' => '<circle cx="11" cy="11" r="7" /><path d="M21 21l-4.3-4.3" /><path d="M8 11h6M11 8v6" />',
        'anomaly' => '<path d="M3 12h4l2.5-6 4 12 2.5-6H21" />',
        'optimize' => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3" /><path d="M1 14h6M9 8h6M17 16h6" />',
        'forecast' => '<path d="M3 3v18h18" /><path d="M7 15l4-4 3 3 6-7" /><path d="M16 7h4v4" />',
        '_default' => '<circle cx="12" cy="12" r="9" /><path d="M12 8v4l3 2" />',
    ];
@endphp

<section class="c-caps">
    <div class="container">
        <h2 class="c-rich-heading text-center" data-reveal>{{ $caps['title'] ?? '' }}</h2>
        <div class="c-caps__grid">
            @foreach ($caps['items'] as $i => $c)
                <article class="c-caps__card" data-reveal data-reveal-delay="{{ ($i % 3) * 0.08 }}">
                    <span class="c-caps__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$c['icon'] ?? ''] ?? $icons['_default'] !!}</svg>
                    </span>
                    <h3 class="c-caps__title">{{ $c['title'] }}</h3>
                    <p class="c-caps__text">{{ $c['text'] }}</p>
                    @if (!empty($c['example']))
                        <span class="c-caps__example">
                            @if (!empty($caps['example_label']))
                                <b>{{ $caps['example_label'] }}:</b>
                            @endif
                            {{ $c['example'] }}
                        </span>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
