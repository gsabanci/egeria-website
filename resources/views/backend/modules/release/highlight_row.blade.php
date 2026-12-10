{{-- Sürüm formunda bir yenilik satırı. Değişkenler: $i, $h --}}
<div class="rel-row border rounded p-4 mb-4">
    <div class="form-row">
        <div class="form-group col-md-3 mb-3">
            <label class="font-size-sm">Alan</label>
            <input type="text" name="highlights[{{ $i }}][area]" class="form-control" maxlength="80" list="rel-areas"
                data-area placeholder="Varlık Yönetimi" value="{{ $h['area'] ?? '' }}">
        </div>
        <div class="form-group col-md-7 mb-3">
            <label class="font-size-sm">Başlık</label>
            <input type="text" name="highlights[{{ $i }}][title]" class="form-control" maxlength="160"
                data-title value="{{ $h['title'] ?? '' }}">
        </div>
        <div class="form-group col-md-2 mb-3 d-flex align-items-end justify-content-end">
            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-light" data-act="up" title="Yukarı taşı">↑</button>
                <button type="button" class="btn btn-light" data-act="down" title="Aşağı taşı">↓</button>
                <button type="button" class="btn btn-light-danger" data-act="remove" title="Sil">✕</button>
            </div>
        </div>
    </div>
    <textarea name="highlights[{{ $i }}][text]" class="form-control" rows="2" maxlength="600"
        placeholder="Kısa açıklama">{{ $h['text'] ?? '' }}</textarea>
</div>
