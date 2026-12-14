{{-- Sözleşme modalları: sayfada yalnızca bir kez basılır (footer bağlantıları ve form onay metinleri aynı modalları açar) --}}
@php
    $closeLabel = trim(strip_tags((string) optional($static_texts->get('kapat'))->value)) ?: 'Kapat';
@endphp
@foreach ($policies as $pol)
    <div class="modal fade c-policy-modal" id="{{ $pol->slug }}-modal" tabindex="-1" role="dialog" aria-labelledby="{{ $pol->slug }}-label"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content c-policy-modal__content">
                <div class="c-policy-modal__header">
                    <span class="c-policy-modal__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5.5c0 4.3-3 8.1-7 9.5-4-1.4-7-5.2-7-9.5V6l7-3z" /><path d="M9 12l2 2 4-4" /></svg>
                    </span>
                    <h4 id="{{ $pol->slug }}-label" class="c-policy-modal__title">
                        {{ $pol->title ?? ucfirst(str_replace('-', ' ', $pol->slug)) }}
                    </h4>
                    <button type="button" class="c-policy-modal__close" data-dismiss="modal" aria-label="{{ $closeLabel }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
                    </button>
                </div>
                <div class="modal-body c-policy-modal__body">
                    <div class="c-policy-modal__text">
                        {!! $pol->content !!}
                    </div>
                </div>
                <div class="c-policy-modal__footer">
                    <button type="button" class="c-career-btn c-policy-modal__ok" data-dismiss="modal">{{ $closeLabel }}</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
