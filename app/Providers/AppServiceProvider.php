<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Image;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap() ;



    View::composer('ecomm.layout.navbar', function ($view) {
        $cartItems = collect(); // فاضي افتراضي
        $images = [];

        if (Auth::check()) {
            $cartItems = Cart::with('product')
                ->where('user_id', Auth::id())
                ->get();

            foreach ($cartItems as $item) {
                $images[$item->product->id] = Image::where('product_id', $item->product->id)->get();
            }
        }

        $view->with(compact('cartItems', 'images'));
    });
    }
}
