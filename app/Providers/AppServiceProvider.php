<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        // Define Gates for Role-Based Access Control (RBAC)

        Gate::define('access-manager', function (User $user) {
            return $user->role === 'Manager';
        });

        Gate::define('access-lecturer', function (User $user) {
            return $user->role === 'Lecturer';
        });

        Gate::define('access-student', function (User $user) {
            return $user->role === 'Student';
        });
    }
}
