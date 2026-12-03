<?php
namespace App\Providers;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider {
    public function register(): void {}
    public function boot(): void {
        // Share the category nav with every storefront page, cached for 10 minutes
        // (invalidated when admin adds a category) — avoids a DB query per render in the layout.
        View::composer('layouts.app', function ($view) {
            $view->with('navCategories', Cache::remember('nav_categories', 600, fn() => Category::where('is_active', true)->orderBy('sort_order')->get()));
        });
    }
}
