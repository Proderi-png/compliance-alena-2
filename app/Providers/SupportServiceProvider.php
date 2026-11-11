<?php

namespace App\Providers;

use App\Models\Support\Ticket;
use App\Policies\Support\TicketPolicy;
use App\Services\Support\TeamInboxCounts;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class SupportServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Una instancia por petición: los contadores de la navegación se calculan una sola vez.
        $this->app->scoped(TeamInboxCounts::class);
    }

    public function boot(): void
    {
        Gate::policy(Ticket::class, TicketPolicy::class);
    }
}
