<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'icon',
        'insurance_type',
        'sort_order',
    ];

    protected $casts = [
        'insurance_type' => 'integer',
        'sort_order'     => 'integer',
    ];

    /**
     * Services that have this feature.
     */
    public function services(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    /**
     * Scope: features for a specific insurance type (or shared).
     */
    public function scopeForType($query, int $type)
    {
        return $query->where(function ($q) use ($type) {
            $q->where('insurance_type', $type)
                ->orWhereNull('insurance_type');
        });
    }
}
