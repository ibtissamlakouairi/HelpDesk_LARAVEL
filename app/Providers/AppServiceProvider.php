<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Ticket;
use App\Observers\TicketObserver;
use App\Models\MaterialDeclaration;
use App\Observers\MaterialDeclarationObserver;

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
        // Observer pour les tickets
        Ticket::observe(TicketObserver::class);

        // Observer pour les déclarations de matériel
        MaterialDeclaration::observe(MaterialDeclarationObserver::class);
    }
}
