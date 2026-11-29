<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $visitor_session_id
 * @property string $state
 * @property string|null $force_route
 * @property string|null $notice
 * @property string|null $nafath_code
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $state_name
 * @property-read \App\Models\VisitorSession $session
 */
class SessionOverride extends Model
{
    use HasFactory;

    protected $fillable = [
        'visitor_session_id',
        'state',
        'force_route',
        'notice',
        'nafath_code',
    ];

    /**
     * State constants
     */
    const STATE_NONE = 'NONE';
    const STATE_APPROVED = 'APPROVED';
    const STATE_REJECTED = 'REJECTED';
    const STATE_REDIRECT = 'REDIRECT';
    const STATE_NAFATH_REQUIRED = 'NAFATH_REQUIRED';

    /**
     * Get the session this override belongs to
     */
    public function session()
    {
        return $this->belongsTo(VisitorSession::class, 'visitor_session_id');
    }

    /**
     * Check if override is active (any state except NONE)
     */
    public function isActive(): bool
    {
        return $this->state !== self::STATE_NONE;
    }

    /**
     * Check if approved
     */
    public function isApproved(): bool
    {
        return $this->state === self::STATE_APPROVED;
    }

    /**
     * Check if rejected
     */
    public function isRejected(): bool
    {
        return $this->state === self::STATE_REJECTED;
    }

    /**
     * Check if redirect required
     */
    public function isRedirect(): bool
    {
        return $this->state === self::STATE_REDIRECT;
    }

    /**
     * Check if Nafath required
     */
    public function isNafathRequired(): bool
    {
        return $this->state === self::STATE_NAFATH_REQUIRED;
    }

    /**
     * Clear override (reset to NONE)
     */
    public function clear()
    {
        $this->update([
            'state' => self::STATE_NONE,
            'force_route' => null,
            'notice' => null,
            'nafath_code' => null,
        ]);
    }

    /**
     * Set approved state
     */
    public function approve()
    {
        $this->update(['state' => self::STATE_APPROVED]);
    }

    /**
     * Set rejected state
     */
    public function reject(?string $notice = null)
    {
        $this->update([
            'state' => self::STATE_REJECTED,
            'notice' => $notice,
        ]);
    }

    /**
     * Set redirect state
     */
    public function redirect(string $route, ?string $notice = null)
    {
        $this->update([
            'state' => self::STATE_REDIRECT,
            'force_route' => $route,
            'notice' => $notice,
        ]);
    }

    /**
     * Set Nafath required state
     */
    public function requireNafath(?string $code = null)
    {
        $this->update([
            'state' => self::STATE_NAFATH_REQUIRED,
            'nafath_code' => $code,
        ]);
    }

    /**
     * Get formatted state name
     */
    public function getStateNameAttribute(): string
    {
        return match($this->state) {
            self::STATE_NONE => 'لا يوجد',
            self::STATE_APPROVED => 'موافق عليه',
            self::STATE_REJECTED => 'مرفوض',
            self::STATE_REDIRECT => 'إعادة توجيه',
            self::STATE_NAFATH_REQUIRED => 'نفاذ مطلوب',
            default => 'غير معروف',
        };
    }
}
