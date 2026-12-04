<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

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
        Paginator::defaultView('pagination::default');
        Gate::before(function (
            User $user,
            string $ability,
            array $arguments = []
        ) {
            $target = $arguments[0] ?? null;
            if (
                $target instanceof User
                && in_array($ability, ['update', 'delete'], true)
            ) {
                return null;
            }
            if ($target === Ticket::class || $target instanceof Ticket) {
                return null;
            }
            return $user->hasRole('admin') ? true : null;
        });
    }
}
