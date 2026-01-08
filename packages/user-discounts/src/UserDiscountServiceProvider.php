<?php

namespace UserDiscounts;

use Illuminate\Support\ServiceProvider;

class UserDiscountServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        $this->mergeConfigFrom(
            __DIR__ . '/../config/discounts.php',
            'discounts'
        );
    }
}
