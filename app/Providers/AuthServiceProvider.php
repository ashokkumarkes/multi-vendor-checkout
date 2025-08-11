<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Gate::define('isAdmin', fn($user) => $user->user_type === 'admin');
        Gate::define('isSeller', fn($user) => $user->user_type === 'seller');
        Gate::define('isCustomer', fn($user) => $user->user_type === 'customer');
        Gate::define('adminOrSeller', fn($user) => in_array($user->user_type, ['admin', 'seller']));
    }
}
