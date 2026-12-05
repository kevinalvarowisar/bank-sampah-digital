<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define(
            'manage-waste-categories',
            fn (User $user): bool => $user->role === 'petugas',
        );

        Gate::define(
            'manage-reward-items',
            fn (User $user): bool => $user->role === 'petugas',
        );

        Gate::define(
            'manage-customer-accounts',
            fn (User $user): bool => $user->role === 'petugas',
        );

        Gate::define(
            'manage-redemptions',
            fn (User $user): bool => $user->role === 'petugas',
        );

        Gate::define(
            'manage-deposits',
            fn (User $user): bool => $user->role === 'petugas',
        );
    }
}