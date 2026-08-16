<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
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

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('components.layouts.dashboard', function ($view) {
            if (auth()->check()) {
                $view->with('pendingAppointmentsCount', \App\Models\Appointment::where('status', 'pending')->count());
                $view->with('lowStockMedicinesCount', \App\Models\Medicine::whereColumn('stock_qty', '<=', 'low_stock_threshold')->count());
            } else {
                $view->with('pendingAppointmentsCount', 0);
                $view->with('lowStockMedicinesCount', 0);
            }
        });
    }
}
