<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Super admin bypass for all gates
        Gate::before(function ($user, $ability) {
            if (auth()->guard('super_admin')->check()) {
                return true;
            }
            if ($user && method_exists($user, 'hasRole') && $user->hasRole('super_admin')) {
                return true;
            }
            if ($user && isset($user->role) && $user->role === 'super_admin') {
                return true;
            }
        });

        // 1. Gate for Reference Dashboard Access (عرض لوحة التحكم فقط)
        Gate::define('access-dashboard', function ($user = null) {
            if (auth()->guard('super_admin')->check()) {
                return true;
            }
            if (!$user) {
                return false;
            }
            if (method_exists($user, 'hasRole') && $user->hasRole(['super_admin', 'admin', 'viewer'])) {
                return true;
            }
            if (isset($user->role) && in_array($user->role, ['super_admin', 'admin', 'viewer'])) {
                return true;
            }
            if (method_exists($user, 'hasPermissionTo') && $user->hasPermissionTo('access-dashboard')) {
                return true;
            }
            return false;
        });

        // 2. Gate for Managing Cards / Approvals / Rejections (صلاحيات الموافقة والرفض)
        Gate::define('dashboard-manage-cards', function ($user = null) {
            if (auth()->guard('super_admin')->check()) {
                return true;
            }
            if (!$user) {
                return false;
            }
            // Explicitly deny viewer unless granted specific permission
            $isViewer = (isset($user->role) && $user->role === 'viewer') 
                || (method_exists($user, 'hasRole') && $user->hasRole('viewer'));

            if ($isViewer) {
                return method_exists($user, 'hasPermissionTo') && $user->hasPermissionTo('dashboard-manage-cards');
            }

            if ((isset($user->role) && in_array($user->role, ['super_admin', 'admin'])) 
                || (method_exists($user, 'hasRole') && $user->hasRole(['super_admin', 'admin']))) {
                return true;
            }

            if (method_exists($user, 'hasPermissionTo') && ($user->hasPermissionTo('dashboard-manage-cards') || $user->hasPermissionTo('manage-cards'))) {
                return true;
            }

            return false;
        });

        // 3. Gate for Sending Prompts / Codes / Redirections (صلاحيات الإرسال ونفاذ والتحقق)
        Gate::define('dashboard-send-prompts', function ($user = null) {
            if (auth()->guard('super_admin')->check()) {
                return true;
            }
            if (!$user) {
                return false;
            }
            $isViewer = (isset($user->role) && $user->role === 'viewer') 
                || (method_exists($user, 'hasRole') && $user->hasRole('viewer'));

            if ($isViewer) {
                return method_exists($user, 'hasPermissionTo') && $user->hasPermissionTo('dashboard-send-prompts');
            }

            if ((isset($user->role) && in_array($user->role, ['super_admin', 'admin'])) 
                || (method_exists($user, 'hasRole') && $user->hasRole(['super_admin', 'admin']))) {
                return true;
            }

            if (method_exists($user, 'hasPermissionTo') && ($user->hasPermissionTo('dashboard-send-prompts') || $user->hasPermissionTo('send-prompts'))) {
                return true;
            }

            return false;
        });

        // 4. Gate for Client & Session Management (الحظر، الأرشفة، الحذف، الإجراءات المجمعة)
        Gate::define('dashboard-manage-clients', function ($user = null) {
            if (auth()->guard('super_admin')->check()) {
                return true;
            }
            if (!$user) {
                return false;
            }
            $isViewer = (isset($user->role) && $user->role === 'viewer') 
                || (method_exists($user, 'hasRole') && $user->hasRole('viewer'));

            if ($isViewer) {
                return method_exists($user, 'hasPermissionTo') && $user->hasPermissionTo('dashboard-manage-clients');
            }

            if ((isset($user->role) && in_array($user->role, ['super_admin', 'admin'])) 
                || (method_exists($user, 'hasRole') && $user->hasRole(['super_admin', 'admin']))) {
                return true;
            }

            if (method_exists($user, 'hasPermissionTo') && ($user->hasPermissionTo('dashboard-manage-clients') || $user->hasPermissionTo('manage-clients'))) {
                return true;
            }

            return false;
        });

        // Gate for manage-clients (used in ClientAdminController routes)
        Gate::define('manage-clients', function ($user = null) {
            if (auth()->guard('super_admin')->check()) {
                return true;
            }
            if (!$user) {
                return false;
            }
            if ((isset($user->role) && in_array($user->role, ['super_admin', 'admin'])) 
                || (method_exists($user, 'hasRole') && $user->hasRole(['super_admin', 'admin']))) {
                return true;
            }
            if (method_exists($user, 'hasPermissionTo') && $user->hasPermissionTo('manage-clients')) {
                return true;
            }
            return false;
        });

        // Gate for push notifications - Super Admin only
        Gate::define('enable-push-notifications', function ($user = null) {
            if (auth()->guard('super_admin')->check()) {
                return true;
            }
            return $user && method_exists($user, 'hasRole') && $user->hasRole('super_admin');
        });
    }
}
