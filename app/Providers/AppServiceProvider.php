<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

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
        View::composer('layouts.navigation', function ($view) {
            $navigationCategories = Category::whereHas('products', function ($query) {
                $query->where('is_active', true);
            })
                ->orderBy('name')
                ->get();

            $cartItemCount = 0;

            if (Auth::check()) {
                $cart = Cart::where('user_id', Auth::id())
                    ->withSum('items', 'quantity')
                    ->first();

                $cartItemCount = (int) ($cart?->items_sum_quantity ?? 0);
            }

            $view->with(compact('navigationCategories', 'cartItemCount'));
        });
    }
}
