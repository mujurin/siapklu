<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Gate::define('admin-utama', function (User $user) {
            return $user->isAdmin === 'admin';
        });
        Gate::define('admin-pembantu', function (User $user) {
            return $user->isAdmin === 'admin-pembantu' || $user->isAdmin === 'admin';
        });
    }
}
