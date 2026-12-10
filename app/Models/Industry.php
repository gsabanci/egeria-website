<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Industry extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $casts = [
        'sections' => 'array',
    ];

    public function content()
    {
        return $this->hasMany(IndustryContent::class,'industry_guid','industry_guid'); 
    }
}
