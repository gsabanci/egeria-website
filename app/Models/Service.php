<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $casts = [
        'sections' => 'array',
    ];


    public function content()
    {
        return $this->hasMany(ServiceContent::class,'services_guid','services_guid');
    }
}
