<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Image;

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
        Paginator::useBootstrapFive();

        Schema::defaultStringLength(191);

        // Share site settings and gallery images with every view, loaded lazily
        // so artisan commands (e.g. migrate) work before the tables exist.
        View::composer('*', function ($view) {
            static $shared = null;
            if ($shared === null) {
                try {
                    $shared = [
                        'settings' => Setting::pluck('value', 'key')->toArray(),
                        'images' => Image::where('type', 'gallery')->latest()->take(6)->get(),
                    ];
                } catch (\Throwable $e) {
                    $shared = ['settings' => [], 'images' => collect()];
                }
            }
            $view->with($shared);
        });
    }
}
