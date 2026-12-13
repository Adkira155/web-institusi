<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Models\SystemLink;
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
        View::composer(['layouts.public', 'layouts.admin'], function ($view) {
            try {
                $siteSetting = SiteSetting::query()->first();
                $systemLinks = SystemLink::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get();
            } catch (\Throwable $exception) {
                $siteSetting = null;
                $systemLinks = collect();
            }

            $view->with([
                'siteSetting' => $siteSetting,
                'systemLinks' => $systemLinks,
            ]);
        });
    }
}
