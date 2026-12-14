{{-- Neden maddesi satırı. Değişkenler: $i, $row --}}
<div class="rp-row border rounded p-4 mb-3">
    <div class="d-flex align-items-start">
        <div class="flex-grow-1 mr-3">
            <input type="text" class="form-control mb-3" name="why[items][{{ $i }}][title]" maxlength="160" placeholder="Başlık" value="{{ $row['title'] ?? '' }}">
            <textarea class="form-control" name="why[items][{{ $i }}][text]" rows="2" maxlength="800" placeholder="Açıklama (madde açılınca gösterilir)">{{ $row['text'] ?? '' }}</textarea>
        </div>
        @include('backend.modules.service.sections._controls')
    </div>
</div>
