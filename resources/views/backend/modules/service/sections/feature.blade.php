{{-- Öne çıkan çözüm slaytı satırı. Değişkenler: $i, $row, $services --}}
<div class="rp-row border rounded p-4 mb-3">
    <div class="d-flex align-items-start">
        <div class="flex-grow-1 mr-3">
            <div class="form-row">
                <div class="form-group col-md-5 mb-3">
                    <label class="font-size-sm">Bağlı çözüm <small class="text-muted">(görsel ve bağlantı buradan gelir)</small></label>
                    <select class="form-control" name="features[items][{{ $i }}][service]">
                        <option value="">— Bağlantı yok —</option>
                        @foreach ($services as $svc)
                            <option value="{{ $svc->slug }}" @if (($row['service'] ?? '') === $svc->slug) selected @endif>{{ $svc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-7 mb-3">
                    <label class="font-size-sm">Başlık</label>
                    <input type="text" class="form-control" name="features[items][{{ $i }}][title]" maxlength="160" value="{{ $row['title'] ?? '' }}">
                </div>
            </div>
            <textarea class="form-control" name="features[items][{{ $i }}][text]" rows="2" maxlength="800" placeholder="Açıklama">{{ $row['text'] ?? '' }}</textarea>
        </div>
        @include('backend.modules.service.sections._controls')
    </div>
</div>
