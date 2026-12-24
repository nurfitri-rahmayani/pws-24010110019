<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Hanya admin yang boleh menambah, mengubah, dan menghapus province
        Gate::define('manage-provinces', fn (User $user) => $user->isAdmin());

        // Admin dan operator boleh mengelola cities dan districts
        Gate::define('manage-regions', fn (User $user) => $user->isAdmin() || $user->isOperator());

        // Hanya admin yang boleh memulihkan (restore) cities dan districts
        Gate::define('restore-regions', fn (User $user) => $user->isAdmin());
    }
}