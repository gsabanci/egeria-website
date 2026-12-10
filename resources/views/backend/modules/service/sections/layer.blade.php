{{-- Nasıl çalışır: katman satırı. Değişkenler: $i, $row --}}
<div class="rp-row border rounded p-4 mb-3">
    <div class="d-flex align-items-start">
        <div class="flex-grow-1 mr-3">
            <div class="form-row">
                <div class="form-group col-md-5 mb-3">
                    <label class="font-size-sm">Katman adı</label>
                    <input type="text" class="form-control" name="how[layers][{{ $i }}][title]" maxlength="160" value="{{ $row['title'] ?? '' }}">
                </div>
                <div class="form-group col-md-7 mb-3">
                    <label class="font-size-sm">Etiketler <small class="text-muted">(virgülle ayırın)</small></label>
                    <input type="text" class="form-control" name="how[layers][{{ $i }}][tags]" maxlength="300"
                        value="{{ is_array($row['tags'] ?? null) ? implode(', ', $row['tags']) : ($row['tags'] ?? '') }}">
                </div>
            </div>
            <textarea class="form-control" name="how[layers][{{ $i }}][text]" rows="2" maxlength="800" placeholder="Açıklama (katmana tıklanınca gösterilir)">{{ $row['text'] ?? '' }}</textarea>
        </div>
        @include('backend.modules.service.sections._controls')
    </div>
</div>
