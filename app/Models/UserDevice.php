<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserDevice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_type',
        'owner_id',
        'device_id',
        'fingerprint',      // Added
        'ip',
        'ip_address',       // Added (alternative name)
        'user_agent',
        'platform',
        'browser',
        'location',
        'status',
        'first_seen_at',
        'last_seen_at',
        'last_seen',        // Added (alternative name)
    ];

    protected $casts = [
        'first_seen_at' => 'datetime',
        'last_seen_at'  => 'datetime',
        'last_seen'     => 'datetime',
    ];

    /**
     * Get the owner (User, Admin, etc.)
     */
    public function owner()
    {
        return $this->morphTo();
    }

    /**
     * Scope for active devices in last X minutes
     */
    public function scopeActive($query, $minutes = 5)
    {
        return $query->where('last_seen_at', '>=', now()->subMinutes($minutes))
                     ->where('status', 'active');
    }

    /**
     * Scope: Blocked devices
     */
    public function scopeBlocked($query)
    {
        return $query->where('status', 'blocked');
    }

    /**
     * Scope: Recently seen (last N days)
     */
    public function scopeRecentlySeen($query, $days = 30)
    {
        return $query->where('last_seen_at', '>=', now()->subDays($days));
    }

    /**
     * Scope for specific owner
     */
    public function scopeForOwner($query, $ownerType, $ownerId)
    {
        return $query->where('owner_type', $ownerType)
                     ->where('owner_id', $ownerId);
    }

    /**
     * Check if device is blocked
     */
    public function isBlocked(): bool
    {
        return $this->status === 'blocked';
    }

    /**
     * Check if device is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Block this device
     */
    public function block(): bool
    {
        return $this->update(['status' => 'blocked']);
    }

    /**
     * Unblock this device
     */
    public function unblock(): bool
    {
        return $this->update(['status' => 'active']);
    }

    /**
     * Get device display name (Platform + Browser)
     */
    public function getDisplayNameAttribute(): string
    {
        $platform = $this->platform ?: 'Unknown OS';
        $browser = $this->browser ?: 'Unknown Browser';
        return $platform . ' - ' . $browser;
    }

    /**
     * Get formatted last seen time
     */
    public function getLastSeenFormattedAttribute(): string
    {
        if (!$this->last_seen_at) {
            return __('messages.devices.never_seen');
        }
        return $this->last_seen_at->diffForHumans();
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'active' => 'success',
            'blocked' => 'danger',
            'inactive' => 'warning',
            default => 'secondary',
        };
    }

    /**
     * Get icon based on platform
     */
    public function getPlatformIconAttribute(): string
    {
        $platform = strtolower($this->platform ?? '');
        
        if (str_contains($platform, 'windows')) return 'fab fa-windows';
        if (str_contains($platform, 'mac') || str_contains($platform, 'ios')) return 'fab fa-apple';
        if (str_contains($platform, 'android')) return 'fab fa-android';
        if (str_contains($platform, 'linux')) return 'fab fa-linux';
        
        return 'fas fa-desktop';
    }

    /**
     * Get browser icon
     */
    public function getBrowserIconAttribute(): string
    {
        $browser = strtolower($this->browser ?? '');
        
        if (str_contains($browser, 'chrome')) return 'fab fa-chrome';
        if (str_contains($browser, 'firefox')) return 'fab fa-firefox';
        if (str_contains($browser, 'safari')) return 'fab fa-safari';
        if (str_contains($browser, 'edge')) return 'fab fa-edge';
        if (str_contains($browser, 'opera')) return 'fab fa-opera';
        
        return 'fas fa-globe';
    }
}
