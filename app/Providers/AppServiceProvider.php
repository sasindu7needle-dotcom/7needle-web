<?php

namespace App\Providers;

use App\Http\Controllers\AdminController;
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
        view()->composer('*', function ($view) {
            $contentRoot = rtrim((string) config('site.content_root'), '/\\');
            $headerPath = $contentRoot.DIRECTORY_SEPARATOR.'header_settings.json';
            $footerPath = $contentRoot.DIRECTORY_SEPARATOR.'footer_settings.json';

            $headerSettings = file_exists($headerPath) ? json_decode(file_get_contents($headerPath), true) : [];
            $footerSettings = file_exists($footerPath) ? json_decode(file_get_contents($footerPath), true) : [];
            $footerServices = array_slice((new AdminController())->getPageSettings('services')['services'] ?? [], 0, 5);

            $view->with(compact('headerSettings', 'footerSettings', 'footerServices'));
        });
    }
}
