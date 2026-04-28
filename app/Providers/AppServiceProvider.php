<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // Tambahkan ini
use App\Models\User; // Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Mendefinisikan Gate 'manage-projects'
        Gate::define('manage-projects', function (User $user) {
            return $user->role === 'admin';
        });

        // Mendefinisikan Gate 'manage-users' (Admin)
        Gate::define('manage-users', function (User $user) {
            return $user->role === 'admin';
        });
    }
}