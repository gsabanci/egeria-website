<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * IFS Cloud sürümü. highlights: [['area' => ..., 'title' => ..., 'text' => ...], ...]
 */
class Release extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = ['id', 'release_guid'];

    protected $casts = [
        'highlights' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    /** Öne çıkanlar alan adına göre gruplanmış hâlde (sıra korunur) */
    public function highlightsByArea(): array
    {
        $groups = [];
        foreach ((array) $this->highlights as $h) {
            $area = trim((string) ($h['area'] ?? ''));
            $groups[$area][] = $h;
        }
        return $groups;
    }
}
