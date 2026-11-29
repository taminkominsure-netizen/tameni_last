<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $sid
 * @property string $ip
 * @property string|null $ua
 * @property string|null $current_page
 * @property \Illuminate\Support\Carbon|null $last_seen
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\VisitorEvent[] $events
 * @property-read \App\Models\SessionOverride|null $override
 */
class VisitorSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'sid',
        'ip',
        'ua',
        'current_page',
        'last_seen',
    ];

    protected $casts = [
        'last_seen' => 'datetime',
    ];

    /**
     * Generate a unique session ID
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($session) {
            if (empty($session->sid)) {
                $session->sid = (string) Str::uuid();
            }
        });
    }

    /**
     * Get all events for this session
     */
    public function events()
    {
        return $this->hasMany(VisitorEvent::class);
    }

    /**
     * Get the session override (if any)
     */
    public function override()
    {
        return $this->hasOne(SessionOverride::class);
    }

    /**
     * Check if session is active (last_seen within 5 minutes)
     */
    public function isActive(): bool
    {
        return $this->last_seen && $this->last_seen->diffInMinutes(now()) <= 5;
    }

    /**
     * Get the latest event
     */
    public function latestEvent()
    {
        return $this->hasOne(VisitorEvent::class)->latestOfMany();
    }

    /**
     * Scope: Get only active sessions
     */
    public function scopeActive($query)
    {
        return $query->where('last_seen', '>=', now()->subMinutes(5));
    }

    /**
     * Scope: Get only inactive sessions
     */
    public function scopeInactive($query)
    {
        return $query->where('last_seen', '<', now()->subMinutes(5));
    }

    /**
     * Scope: Get recent sessions (last X minutes)
     */
    public function scopeRecent($query, int $minutes = 30)
    {
        return $query->where('last_seen', '>=', now()->subMinutes($minutes));
    }

    /**
     * Scope: Order by activity (most recent first)
     */
    public function scopeByActivity($query)
    {
        return $query->orderBy('last_seen', 'desc');
    }

    /**
     * Update last_seen timestamp
     */
    public function touchLastSeen()
    {
        $this->update(['last_seen' => now()]);
    }
}
