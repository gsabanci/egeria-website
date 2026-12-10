{{-- Yetenek kartı satırı. Değişkenler: $i, $row, $icons --}}
<div class="rp-row border rounded p-4 mb-3">
    <div class="d-flex align-items-start">
        <div class="flex-grow-1 mr-3">
            <div class="form-row">
                <div class="form-group col-md-3 mb-3">
                    <label class="font-size-sm">Simge</label>
                    <select class="form-control" name="capabilities[items][{{ $i }}][icon]">
                        @foreach ($icons as $key => $label)
                            <option value="{{ $key }}" @if (($row['icon'] ?? '') === $key) selected @endif>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4 mb-3">
                    <label class="font-size-sm">Başlık</label>
                    <input type="text" class="form-control" name="capabilities[items][{{ $i }}][title]" maxlength="160" value="{{ $row['title'] ?? '' }}">
                </div>
                <div class="form-group col-md-5 mb-3">
                    <label class="font-size-sm">Örnek</label>
                    <input type="text" class="form-control" name="capabilities[items][{{ $i }}][example]" maxlength="120" value="{{ $row['example'] ?? '' }}">
                </div>
            </div>
            <textarea class="form-control" name="capabilities[items][{{ $i }}][text]" rows="2" maxlength="800" placeholder="Açıklama">{{ $row['text'] ?? '' }}</textarea>
        </div>
        @include('backend.modules.service.sections._controls')
    </div>
</div>
