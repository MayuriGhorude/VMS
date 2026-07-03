<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::define('approve-jobcard', function (\App\Models\User $user) {
            return $user->isAdmin() || $user->isManager();
        });

        \Illuminate\Support\Facades\Gate::define('approve-quotation', function (\App\Models\User $user) {
            return $user->isAdmin() || $user->isManager();
        });

        \Illuminate\Support\Facades\Gate::define('approve-consumption', function (\App\Models\User $user) {
            return $user->isAdmin();
        });

        \Illuminate\Support\Facades\Gate::define('approve-invoice', function (\App\Models\User $user) {
            return $user->isAdmin();
        });

        \Illuminate\Support\Facades\Gate::define('update-work-status', function (\App\Models\User $user) {
            return $user->isAdmin() || $user->isManager() || $user->isTechnician();
        });

        // Register auto workflow events & listeners
        \Illuminate\Support\Facades\Event::listen(
            \App\Events\JobCardApproved::class,
            \App\Listeners\CreateQuotation::class
        );

        \Illuminate\Support\Facades\Event::listen(
            \App\Events\QuotationApproved::class,
            \App\Listeners\CreateConsumption::class
        );

        \Illuminate\Support\Facades\Event::listen(
            \App\Events\ConsumptionApproved::class,
            \App\Listeners\CreateInvoiceAndDeductStock::class
        );
    }
}
