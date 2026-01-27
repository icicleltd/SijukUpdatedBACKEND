<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Override Tyro Dashboard route to show super admin dashboard for super-admin users
        // This must be registered AFTER Tyro Dashboard routes to take precedence
        Route::middleware(['web', 'auth'])->group(function () {
            Route::get('/dashboard', function () {
                $user = auth()->user();
                
                if (!$user) {
                    return redirect('/login');
                }

                // Check if user has super-admin role (check multiple possible role names)
                $isSuperAdmin = $user->hasRole('super-admin') || 
                                $user->hasRole('superadmin') || 
                                $user->hasRole('Super Admin') ||
                                (method_exists($user, 'tyroRoleSlugs') && in_array('super-admin', $user->tyroRoleSlugs()));

                // Redirect restaurant owners and staff to restaurant dashboard
                if (!$isSuperAdmin && ($user->hasRole('restaurant-owner') || $user->hasRole('staff'))) {
                    return redirect('/restaurant/dashboard');
                }

                // Show super admin dashboard for super-admin users
                if ($isSuperAdmin) {
                    return app()->make(\App\Http\Controllers\Admin\SuperAdminDashboardController::class)->index();
                }

                // For other users, show the default Tyro dashboard
                return app()->make(\HasinHayder\Tyro\Http\Controllers\DashboardController::class)->index();
            })->name('tyro-dashboard.index');
        });
    }
}
