<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Support\Countries;
use App\Support\Phone;

class Office extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function city()
    {
        return $this->hasOne(City::class,'city_guid','city_guid');
    }

    /** Kayıtlı ülke; eski kayıtlarda yoksa numaranın ülke kodundan bulunur */
    public function getCountryIsoAttribute(): string
    {
        if (Countries::exists($this->country_code)) {
            return strtoupper($this->country_code);
        }
        return Countries::fromPhone($this->phone) ?? Countries::DEFAULT;
    }

    public function getCountryNameAttribute(): string
    {
        return (string) Countries::name($this->country_iso);
    }

    /** Ülkeye göre biçimlendirilmiş telefon: +90 (232) 446 81 10 / +359 87 694 7755 */
    public function getFormattedPhoneAttribute(): string
    {
        return Phone::forCountry($this->phone, $this->country_iso);
    }

    /** "tel:" bağlantısı için: +902324468110 */
    public function getTelLinkAttribute(): string
    {
        return Phone::telForCountry($this->phone, $this->country_iso);
    }

    /** Düzenleme formundaki telefon alanı için ülke kodsuz numara */
    public function getNationalPhoneAttribute(): string
    {
        return Phone::groupNational((string) Countries::dial($this->country_iso), Phone::national($this->phone, $this->country_iso));
    }
}
