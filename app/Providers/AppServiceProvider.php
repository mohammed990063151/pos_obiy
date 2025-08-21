<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Models\Order;
use App\Models\Expense;
use App\Models\StockMovement;
use App\Observers\OrderObserver;
use App\Observers\ExpenseObserver;
use App\Observers\StockMovementObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
         Order::observe(OrderObserver::class);
    Expense::observe(ExpenseObserver::class);
    StockMovement::observe(StockMovementObserver::class);
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
