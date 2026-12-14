{{--
    "Sayfa Bölümleri" sekmesi: çözüm sayfasının bölümlü (yeni) düzeni.
    Değişkenler: $service, $same_lang_services
--}}
@php
    $sec = $service->sections ?? [];
    $lead = old('lead', $sec['lead'] ?? '');
    $how = old('how', $sec['how'] ?? []);
    $caps = old('capabilities', $sec['capabilities'] ?? []);
    $why = old('why', $sec['why'] ?? []);
    $features = old('features', $sec['features'] ?? []);
    $icons = \App\Http\Controllers\Admin\ServiceController::CAPABILITY_ICONS;
    $isRich = !empty($sec['lead']) || !empty($sec['why']) || !empty($sec['features']) || !empty($sec['how']) || !empty($sec['capabilities']);
@endphp

<form action="{{ route('admin.service_sections_update') }}" method="POST" class="mt-5" id="sectionsForm">
    @csrf
    <input type="hidden" name="services_guid" value="{{ $service->services_guid }}">

    <div class="alert alert-custom alert-light-{{ $isRich ? 'success' : 'warning' }} py-3 mb-6">
        <div class="alert-text">
            @if ($isRich)
                Bu sayfa <strong>yeni bölümlü düzende</strong> görünüyor.
            @else
                Bu sayfa şu an <strong>eski düzende</strong> (İçerik ve Çözüm İçerik sekmeleri) görünüyor.
            @endif
            Aşağıdaki bölümlerden en az biri doluysa sayfa yeni düzende açılır; hepsi boşsa eski düzene döner.
            Bir bölümü gizlemek için maddelerini silmeniz yeterli. Bu kayıt <strong>{{ strtoupper($service->lang_code) }}</strong>
            diline aittir; diğer diller kendi kayıtlarından düzenlenir.
        </div>
    </div>

    {{-- 1. Giriş --}}
    <div class="card card-custom card-border mb-6">
        <div class="card-header"><h3 class="card-title">1. Giriş paragrafı</h3></div>
        <div class="card-body">
            <textarea class="form-control" name="lead" rows="4" maxlength="2000"
                placeholder="Sayfanın üst kısmının hemen altında, ortalanmış büyük metin">{{ $lead }}</textarea>
        </div>
    </div>

    {{-- 2. Nasıl çalışır --}}
    <div class="card card-custom card-border mb-6">
        <div class="card-header">
            <h3 class="card-title flex-column align-items-start">
                <span>2. "Nasıl çalışır?" şeması</span>
                <small class="text-muted mt-1">Katmanlar alttan üste dizilir: ilk satır şemanın en altında durur.</small>
            </h3>
        </div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-8">
                    <label>Başlık</label>
                    <input type="text" class="form-control" name="how[title]" maxlength="160" value="{{ $how['title'] ?? '' }}">
                </div>
                <div class="form-group col-md-4">
                    <label>Yan şerit yazısı</label>
                    <input type="text" class="form-control" name="how[rail]" maxlength="40" placeholder="IFS Cloud" value="{{ $how['rail'] ?? '' }}">
                </div>
            </div>
            <div class="form-group">
                <label>Açıklama</label>
                <textarea class="form-control" name="how[intro]" rows="2" maxlength="800">{{ $how['intro'] ?? '' }}</textarea>
            </div>
            <label class="font-weight-bold">Katmanlar</label>
            <div data-repeat>
                <div data-repeat-list>
                    @foreach (array_values($how['layers'] ?? []) as $i => $row)
                        @include('backend.modules.service.sections.layer', ['i' => $i, 'row' => $row])
                    @endforeach
                </div>
                <template data-repeat-tpl>
                    @include('backend.modules.service.sections.layer', ['i' => '__I__', 'row' => []])
                </template>
                <button type="button" class="btn btn-light-primary btn-sm" data-rp-add>+ Katman ekle</button>
            </div>
            <div class="form-row mt-6">
                <div class="form-group col-md-4 mb-0">
                    <label>Sonuç şeridi başlığı</label>
                    <input type="text" class="form-control" name="how[outcome][title]" maxlength="160" value="{{ $how['outcome']['title'] ?? '' }}">
                </div>
                <div class="form-group col-md-8 mb-0">
                    <label>Sonuç şeridi metni</label>
                    <textarea class="form-control" name="how[outcome][text]" rows="2" maxlength="800">{{ $how['outcome']['text'] ?? '' }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Yetenekler --}}
    <div class="card card-custom card-border mb-6">
        <div class="card-header"><h3 class="card-title">3. Yetenek kartları</h3></div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-8">
                    <label>Başlık</label>
                    <input type="text" class="form-control" name="capabilities[title]" maxlength="160" value="{{ $caps['title'] ?? '' }}">
                </div>
                <div class="form-group col-md-4">
                    <label>"Örnek" etiketi</label>
                    <input type="text" class="form-control" name="capabilities[example_label]" maxlength="40" placeholder="Örnek" value="{{ $caps['example_label'] ?? '' }}">
                </div>
            </div>
            <div data-repeat>
                <div data-repeat-list>
                    @foreach (array_values($caps['items'] ?? []) as $i => $row)
                        @include('backend.modules.service.sections.capability', ['i' => $i, 'row' => $row])
                    @endforeach
                </div>
                <template data-repeat-tpl>
                    @include('backend.modules.service.sections.capability', ['i' => '__I__', 'row' => []])
                </template>
                <button type="button" class="btn btn-light-primary btn-sm" data-rp-add>+ Kart ekle</button>
            </div>
        </div>
    </div>

    {{-- 4. Neden --}}
    <div class="card card-custom card-border mb-6">
        <div class="card-header"><h3 class="card-title">4. Açılır maddeler (ör. "Neden IFS Cloud?")</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label>Başlık</label>
                <input type="text" class="form-control" name="why[title]" maxlength="160" value="{{ $why['title'] ?? '' }}">
            </div>
            <div data-repeat>
                <div data-repeat-list>
                    @foreach (array_values($why['items'] ?? []) as $i => $row)
                        @include('backend.modules.service.sections.why', ['i' => $i, 'row' => $row])
                    @endforeach
                </div>
                <template data-repeat-tpl>
                    @include('backend.modules.service.sections.why', ['i' => '__I__', 'row' => []])
                </template>
                <button type="button" class="btn btn-light-primary btn-sm" data-rp-add>+ Madde ekle</button>
            </div>
        </div>
    </div>

    {{-- 5. Öne çıkan çözümler --}}
    <div class="card card-custom card-border mb-6">
        <div class="card-header"><h3 class="card-title">5. Öne çıkan çözümler (slayt)</h3></div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-8">
                    <label>Başlık</label>
                    <input type="text" class="form-control" name="features[title]" maxlength="160" value="{{ $features['title'] ?? '' }}">
                </div>
                <div class="form-group col-md-4">
                    <label>Buton yazısı</label>
                    <input type="text" class="form-control" name="features[link_text]" maxlength="60" placeholder="Çözümü inceleyin" value="{{ $features['link_text'] ?? '' }}">
                </div>
            </div>
            <div data-repeat>
                <div data-repeat-list>
                    @foreach (array_values($features['items'] ?? []) as $i => $row)
                        @include('backend.modules.service.sections.feature', ['i' => $i, 'row' => $row, 'services' => $same_lang_services])
                    @endforeach
                </div>
                <template data-repeat-tpl>
                    @include('backend.modules.service.sections.feature', ['i' => '__I__', 'row' => [], 'services' => $same_lang_services])
                </template>
                <button type="button" class="btn btn-light-primary btn-sm" data-rp-add>+ Slayt ekle</button>
            </div>
        </div>
    </div>

    <div class="form-group mb-10">
        <button type="submit" class="btn btn-primary font-weight-bold px-8">Kaydet</button>
        @if ($service->is_active)
            <a href="{{ route('service_detail', ['slug' => $service->slug]) }}?lang={{ $service->lang_code }}" target="_blank" rel="noopener" class="btn btn-light ml-2">Sitede görüntüle</a>
        @endif
    </div>
</form>
