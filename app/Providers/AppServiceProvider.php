<?php

namespace App\Providers;

use App\Models\Cart;
use Carbon\Carbon;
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
        View::composer('*', function ($view) {
            $cartCount = 0;

            if (session('customer_logged_in') && session('customer_id')) {
                $cartCount = Cart::where('id_pelanggan', session('customer_id'))
                    ->distinct('id_obat')
                    ->count('id_obat');
            }

            $view->with('cartCount', $cartCount);
        });
        Carbon::setLocale('id');
    }
}
