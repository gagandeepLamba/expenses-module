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
         $this->app->bind(
        \Modules\Expenses\Repositories\ExpenseRepositoryInterface::class,
        \Modules\Expenses\Repositories\EloquentExpenseRepository::class
        );


    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
