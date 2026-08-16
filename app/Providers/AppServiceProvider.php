<?php

namespace App\Providers;
use App\Models\CourseCategory;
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
        $categories = CourseCategory::where(
        'status',
        1
    )->get();

    View::share(
        'courseCategories',
        $categories
    );

    }
}