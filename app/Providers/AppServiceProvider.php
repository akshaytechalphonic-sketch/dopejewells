<?php

namespace App\Providers;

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

    public function boot(): void
    {
        // Share all public settings as an object
        $settingsArray = app(\App\Services\SettingsService::class)->getAllSettings();
        \Illuminate\Support\Facades\View::share('setting', (object)$settingsArray);
          view()->composer(
        ['components.header', 'components.footer', 'frontend.home'],
        
        function ($view) {
            $view->with(
                'headerCategories',
                \App\Models\Category::whereNull('parent_category_id')
                    ->with('children')
                    ->get()
            );
        });
    }
}
