<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\SidebarMenu;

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
        // Share $menus with any view that needs it (e.g., the sidebar or layout)
        View::composer(['partials.sidebar', 'layouts.app'], function ($view) {
            $menus = SidebarMenu::where('is_active', 1)
                ->orderBy('order_no')
                ->get();

            $view->with('menus', $menus);
        });

        // If you prefer sharing with ALL views, use:
        // View::share('menus', SidebarMenu::where('is_active', 1)->orderBy('order_no')->get());
    }
}
