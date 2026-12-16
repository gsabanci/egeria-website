<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected static function booted()
    {
        // c_guid boş kalırsa admin'deki Kategoriler sayfası düzenleme linkini oluşturamayıp çöküyordu
        static::creating(function (Category $category) {
            if (empty($category->c_guid)) {
                $category->c_guid = (string) Str::uuid();
            }
        });
    }
}
