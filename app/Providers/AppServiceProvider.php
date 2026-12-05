<?php

namespace App\Providers;

use App\Models\Category;
use App\Support\Cart;
use Illuminate\Foundation\Events\LocaleUpdated;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Cart::class);
    }

    public function boot(): void
    {
        // Syrian (Levantine) month names: "كانون الأول" rather than "ديسمبر".
        Event::listen(LocaleUpdated::class, fn (LocaleUpdated $e) => Carbon::setLocale($e->locale === 'ar' ? 'ar_SY' : $e->locale));

        View::composer('layouts.app', function ($view) {
            $view->with([
                'navCategories' => Schema::hasTable('categories') ? Category::active()->get() : collect(),
                'cartCount' => app(Cart::class)->count(),
                'wishlistCount' => auth()->user()?->wishlist()->count() ?? 0,
            ]);
        });
    }
}
