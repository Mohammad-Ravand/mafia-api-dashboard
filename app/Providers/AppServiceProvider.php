<?php

namespace App\Providers;

use App\Services\DateService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register DateService as singleton
        $this->app->singleton(DateService::class, function ($app) {
            return new DateService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Use Bootstrap 4 pagination views
        Paginator::defaultView('vendor.pagination.admin');
        Paginator::defaultSimpleView('vendor.pagination.simple-bootstrap-4');

        // Share current date with all views
        View::composer('*', function ($view) {
            $dateService = app(DateService::class);
            $view->with('currentDate', $dateService->getCurrentDate());
            $view->with('currentDateTime', $dateService->getCurrentDateTime());
        });
    }
}
