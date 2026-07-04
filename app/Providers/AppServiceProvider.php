<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\View;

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
        view()->composer(['components.header'],function($view){
            $view->with('ProductCategory', ProductCategory::all());
        });
        
        $gseo = \App\Models\GlobalSeo::first();
        View::share('gseo', $gseo);

    }
}


