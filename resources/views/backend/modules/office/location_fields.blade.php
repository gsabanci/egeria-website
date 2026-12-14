{{--
    Ofis ekle/düzenle: Ülke -> Şehir (ülkeye göre süzülür) -> Telefon (ülke kodu otomatik).
    Parametreler: $selectedCountry (ISO kodu), $selectedCity (city_guid ya da null), $nationalPhone (ülke kodsuz numara)
--}}
<div class="form-group col-4">
    <label class="col-form-label">Ülke</label>
    <select name="country_code" class="form-control js-country" required>
        @foreach ($countries as $iso => $country)
            <option value="{{ $iso }}" data-dial="{{ $country['dial'] }}" {{ $iso === $selectedCountry ? 'selected' : '' }}>
                {{ $country['name'] }} (+{{ $country['dial'] }})
            </option>
        @endforeach
    </select>
</div>
<div class="form-group col-4">
    <label class="col-form-label">Şehir</label>
    <select name="city_guid" class="form-control js-city" required>
        <option value="">Şehir seçin</option>
        @foreach ($cities as $city)
            <option value="{{ $city->city_guid }}" data-country="{{ $city->country_code }}"
                {{ $city->city_guid === $selectedCity ? 'selected' : '' }}>{{ $city->name }}</option>
        @endforeach
    </select>
    <small class="form-text text-muted js-city-empty" style="display:none">Bu ülke için kayıtlı şehir yok.</small>
</div>
<div class="form-group col-4">
    <label class="col-form-label">Telefon Numarası</label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text js-dial">+{{ $countries[$selectedCountry]['dial'] ?? '' }}</span>
        </div>
        <input type="tel" class="form-control js-national-phone" name="phone" value="{{ $nationalPhone }}"
            maxlength="20" autocomplete="off">
    </div>
</div>
