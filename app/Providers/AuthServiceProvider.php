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
        });

        // Gate for Reference Dashboard Access
        Gate::define('access-dashboard', function ($user = null) {
            return auth()->check() || auth()->guard('super_admin')->check();
        });

        // Distinct action gates
        Gate::define('dashboard-manage-cards', function ($user = null) {
            return auth()->guard('super_admin')->check() || ($user && method_exists($user, 'hasRole') && $user->hasRole('admin'));
        });

        Gate::define('dashboard-send-prompts', function ($user = null) {
            return auth()->guard('super_admin')->check() || ($user && method_exists($user, 'hasRole') && $user->hasRole('admin'));
        });

        // Gate for push notifications - Super Admin only
        Gate::define('enable-push-notifications', function ($user = null) {
            // Check if authenticated as super admin
            if (auth()->guard('super_admin')->check()) {
                return true;
            }
            
            // Or check user roles if applicable
            return $user && method_exists($user, 'hasRole') && $user->hasRole('super_admin');
        });
    }
}
