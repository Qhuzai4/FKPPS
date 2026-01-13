<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{

    public function boot(): void
    {
        // Define the security rules (Gates)
        Gate::define('access-manager', function (User $user) {
            // use strtolower to make the check case-insensitive
            return strtolower($user->role) === 'manager';
        });

        Gate::define('access-lecturer', function (User $user) {
            return strtolower($user->role) === 'lecturer';
        });

        Gate::define('access-student', function (User $user) {
            return strtolower($user->role) === 'student';
        });

        // Keep your notification logic here
        View::composer('layouts.app', function ($view) {
            if (Auth::check() && Auth::user()->role === 'manager') {
                $view->with('pendingCount', User::where('account_status', 'Pending')->count());
            } else {
                $view->with('pendingCount', 0);
            }
        });
    }
}
