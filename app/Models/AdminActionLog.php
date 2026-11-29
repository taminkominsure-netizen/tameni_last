<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Admin Action Log Model
 * 
 * Logs all admin actions for audit trail and compliance
 * 
 * @property int $id
 * @property int|null $admin_id
 * @property string $action
 * @property int|null $visitor_session_id
 * @property int|null $insurance_request_id
 * @property array|null $details
 * @property string|null $ip
 * @property string|null $user_agent
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class AdminActionLog extends Model
{
    protected $table = 'admin_action_logs';

    protected $fillable = [
        'admin_id',
        'action',
        'visitor_session_id',
        'insurance_request_id',
        'details',
        'ip',
        'user_agent',
    ];

    protected $casts = [
        'details' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the admin who performed the action
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /**
     * Get the visitor session related to this action
     */
    public function visitorSession(): BelongsTo
    {
        return $this->belongsTo(VisitorSession::class, 'visitor_session_id');
    }

    /**
     * Get the insurance request related to this action
     */
    public function insuranceRequest(): BelongsTo
    {
        return $this->belongsTo(InsuranceRequest::class, 'insurance_request_id');
    }

    /**
     * Scope: Get actions by admin
     */
    public function scopeByAdmin($query, int $adminId)
    {
        return $query->where('admin_id', $adminId);
    }

    /**
     * Scope: Get actions by type
     */
    public function scopeByAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope: Get recent actions
     */
    public function scopeRecent($query, int $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }
}
