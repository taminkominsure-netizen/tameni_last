<?php

namespace App\Providers;

use App\Models\User;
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
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Gate: Access Dashboard
        Gate::define('access-dashboard', function (User $user) {
            return $user->canAccessDashboard();
        });

        // Gate: Manage Users (Super Admin only)
        Gate::define('manage-users', function (User $user) {
            return $user->isSuperAdmin();
        });

        // Gate: Manage Clients (Admin & Super Admin)
        Gate::define('manage-clients', function (User $user) {
            return $user->isAdmin();
        });

        // Gate: Manage Settings (Super Admin only)
        Gate::define('manage-settings', function (User $user) {
            return $user->isSuperAdmin();
        });

        // Gate: View Only (Viewer role)
        Gate::define('view-only', function (User $user) {
            return $user->hasRole('viewer');
        });

        // Gate: Clear Cache (Admin & Super Admin)
        Gate::define('clear-cache', function (User $user) {
            return $user->isAdmin();
        });
    }
}
