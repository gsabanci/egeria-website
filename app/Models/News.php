<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    /** Sitede yalnızca yayındaki haberler görünür (API'den "draft" gelenler admin onayı bekler) */
    public function scopePublished($query)
    {
        return $query->where('is_active', '1');
    }

    public function category()
    {
        return $this->hasOne(NewsCategory::class, 'nc_guid', 'nc_guid');
    }
}
