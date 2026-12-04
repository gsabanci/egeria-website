{{-- Sözleşme modalları: sayfada yalnızca bir kez basılır (footer bağlantıları ve form onay metinleri aynı modalları açar) --}}
@foreach ($policies as $pol)
    <div class="modal fade" id="{{ $pol->slug }}-modal" tabindex="-1" role="dialog" aria-labelledby="{{ $pol->slug }}-label"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 id="{{ $pol->slug }}-label" class="c-title__heading c-title__heading--medium m-2">
                        {{ $pol->title ?? ucfirst(str_replace('-', ' ', $pol->slug)) }}
                    </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="@lang('Close')">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body c-modal__body m-3">
                    <div class="policy-content-reset">
                        {!! $pol->content !!}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('Close')</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
