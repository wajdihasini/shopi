<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use App\Policies\ReviewPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Simple pagination - Précédent/Suivant seulement
        Paginator::defaultSimpleView('pagination.simple');

        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Order::class,   OrderPolicy::class);
        Gate::policy(Review::class,  ReviewPolicy::class);
    }
}
