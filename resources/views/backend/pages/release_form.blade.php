@extends('backend.layouts.master')
@section('title', ($release->exists ? $release->version . ' Düzenle' : 'Sürüm Ekle') . ' - Yönetici Paneli')

@php
    $isNew = !$release->exists;
    $selLang = old('lang_code', $release->lang_code ?: request('lang', 'tr'));
    $rows = old('highlights', $release->highlights ?: []);
    if (empty($rows)) {
        $rows = [['area' => '', 'title' => '', 'text' => '']];
    }
    $areas = \App\Models\Release::pluck('highlights')->flatten(1)->pluck('area')->filter()->unique()->sort()->values();
@endphp

@section('content')
    @if (session()->has('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0 pl-4">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $isNew ? route('admin.release_store') : route('admin.release_update', $release->release_guid) }}"
        method="POST" enctype="multipart/form-data">
        @csrf
        @if ($isNew && $release->image)
            <input type="hidden" name="copy_image" value="{{ $release->image }}">
        @endif

        <div class="card card-custom mb-6">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title flex-column align-items-start">
                    <span class="card-label font-weight-bolder text-dark">{{ $isNew ? 'Yeni Sürüm' : $release->version . ' (' . strtoupper($release->lang_code) . ')' }}</span>
                    <span class="text-muted mt-2 font-size-sm">
                        @if (request('from'))
                            Kopyalanan içerik yüklendi: seçili dile çevirip kaydedin.
                        @else
                            Sürüm kartı ve detay sayfası bu bilgilerle oluşur.
                        @endif
                    </span>
                </h3>
                <div class="card-toolbar">
                    @if (!$isNew && $release->is_active)
                        <a href="{{ route('release_detail', $release->slug) }}?lang={{ $release->lang_code }}" target="_blank" rel="noopener" class="btn btn-light btn-sm mr-2">Sitede görüntüle</a>
                    @endif
                    <a href="{{ route('admin.releases') }}" class="btn btn-light btn-sm">Listeye dön</a>
                </div>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label>Dil *</label>
                        <select name="lang_code" class="form-control" required>
                            @foreach ($languages as $lang)
                                <option value="{{ $lang->code }}" @if ($selLang === $lang->code) selected @endif>{{ $lang->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Sürüm *</label>
                        <input type="text" name="version" id="rel-version" class="form-control" maxlength="30" required
                            placeholder="27R1" value="{{ old('version', $release->version) }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Yayın tarihi</label>
                        <input type="text" name="release_label" class="form-control" maxlength="60"
                            placeholder="Mayıs 2027" value="{{ old('release_label', $release->release_label) }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Bağlantı</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">/ifs-cloud-surumleri/</span></div>
                            <input type="text" name="slug" id="rel-slug" class="form-control" maxlength="120"
                                placeholder="ifs-cloud-27r1" value="{{ old('slug', $release->slug) }}">
                        </div>
                        <span class="form-text text-muted">Boş bırakılırsa sürümden üretilir. Bir sürümün tüm dillerinde aynı olmalı.</span>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Sıra</label>
                        <input type="number" name="queue" class="form-control" min="0" max="9999"
                            value="{{ old('queue', $release->queue) }}">
                        <span class="form-text text-muted">Küçük olan önce</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Başlık *</label>
                    <input type="text" name="title" id="rel-title" class="form-control" maxlength="255" required
                        placeholder="IFS Cloud 27R1'deki Yenilikler" value="{{ old('title', $release->title) }}">
                </div>
                <div class="form-group">
                    <label>Kısa özet <small class="text-muted">(kartta ve sayfa girişinde, 1–2 cümle)</small></label>
                    <textarea name="summary" class="form-control" rows="2" maxlength="600">{{ old('summary', $release->summary) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Giriş metni <small class="text-muted">(detay sayfasının ilk paragrafı)</small></label>
                    <textarea name="intro" class="form-control" rows="4" maxlength="4000">{{ old('intro', $release->intro) }}</textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>IFS bülten bağlantısı <small class="text-muted">(isteğe bağlı)</small></label>
                        <input type="text" name="factsheet_url" class="form-control" maxlength="500"
                            placeholder="https://www.ifs.com/..." value="{{ old('factsheet_url', $release->factsheet_url) }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Görsel <small class="text-muted">(16:10 yatay, en az 1600×1000 px önerilir; yüklenmezse marka zemini kullanılır)</small></label>
                        @if ($release->image)
                            <div class="d-flex align-items-center mb-3">
                                <img src="{{ asset('storage/industry_photos/' . $release->image) }}" alt="" style="height:64px;border-radius:6px;margin-right:12px">
                                <label class="checkbox mb-0">
                                    <input type="checkbox" name="remove_image" value="1"><span></span>&nbsp;Görseli kaldır
                                </label>
                            </div>
                        @endif
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" name="image" id="rel-image" accept="image/jpeg,image/png,image/webp">
                            <label class="custom-file-label" for="rel-image">Görsel seçin</label>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label class="checkbox">
                        <input type="checkbox" name="is_active" value="1" @if (old('is_active', $isNew && !$errors->any() ? true : $release->is_active)) checked @endif>
                        <span></span>&nbsp;Sitede yayında
                    </label>
                </div>
            </div>
        </div>

        <div class="card card-custom mb-6">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title flex-column align-items-start">
                    <span class="card-label font-weight-bolder text-dark">Öne Çıkan Yenilikler</span>
                    <span class="text-muted mt-2 font-size-sm">Aynı "Alan" adını taşıyan maddeler sitede bir başlık altında toplanır. Başlığı boş satırlar kaydedilmez.</span>
                </h3>
            </div>
            <div class="card-body">
                <datalist id="rel-areas">
                    @foreach ($areas as $a)
                        <option value="{{ $a }}">
                    @endforeach
                </datalist>
                <div id="rel-rows">
                    @foreach ($rows as $i => $h)
                        @include('backend.modules.release.highlight_row', ['i' => $i, 'h' => $h])
                    @endforeach
                </div>
                <button type="button" class="btn btn-light-primary btn-sm" id="rel-add">+ Yenilik ekle</button>
                <template id="rel-row-tpl">
                    @include('backend.modules.release.highlight_row', ['i' => '__I__', 'h' => []])
                </template>
            </div>
        </div>

        <div class="d-flex justify-content-between mb-10">
            <button type="submit" class="btn btn-primary font-weight-bold px-8">Kaydet</button>
        </div>
    </form>

    @if (!$isNew)
        <form action="{{ route('admin.release_delete', $release->release_guid) }}" method="POST"
            onsubmit="return confirm('Bu sürüm kaydı silinsin mi?');" class="mb-10">
            @csrf
            <button type="submit" class="btn btn-light-danger btn-sm">Bu dildeki kaydı sil</button>
        </form>
    @endif
@endsection

@section('js')
    <script>
        (function () {
            var rows = document.getElementById('rel-rows');
            var tpl = document.getElementById('rel-row-tpl');
            var next = rows.children.length + 1000;

            document.getElementById('rel-add').addEventListener('click', function () {
                var html = tpl.innerHTML.replace(/__I__/g, String(next++));
                rows.insertAdjacentHTML('beforeend', html);
                var added = rows.lastElementChild;
                var prev = added.previousElementSibling;
                // yeni satır bir önceki satırın alanını devralır
                if (prev) added.querySelector('[data-area]').value = prev.querySelector('[data-area]').value;
                added.querySelector('[data-title]').focus();
            });

            rows.addEventListener('click', function (e) {
                var btn = e.target.closest('[data-act]');
                if (!btn) return;
                var row = btn.closest('.rel-row');
                var act = btn.getAttribute('data-act');
                if (act === 'remove') {
                    if (rows.children.length === 1) {
                        row.querySelectorAll('input, textarea').forEach(function (el) { el.value = ''; });
                    } else {
                        row.remove();
                    }
                } else if (act === 'up' && row.previousElementSibling) {
                    rows.insertBefore(row, row.previousElementSibling);
                } else if (act === 'down' && row.nextElementSibling) {
                    rows.insertBefore(row.nextElementSibling, row);
                }
            });

            // yeni kayıtta bağlantı ve başlık sürümden önerilir
            var version = document.getElementById('rel-version');
            var slug = document.getElementById('rel-slug');
            var title = document.getElementById('rel-title');
            var slugTouched = slug.value !== '';
            slug.addEventListener('input', function () { slugTouched = true; });
            version.addEventListener('input', function () {
                var v = version.value.trim();
                if (!slugTouched) slug.value = v ? 'ifs-cloud-' + v.toLowerCase().replace(/[^a-z0-9]+/g, '-') : '';
            });

            var file = document.getElementById('rel-image');
            file.addEventListener('change', function () {
                var label = file.nextElementSibling;
                if (file.files.length) label.textContent = file.files[0].name;
            });
        })();
    </script>
@endsection
