<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['magazine.index', 'magazine.create', 'magazine.edit', 'dashboard'], function ($view) {
            if (Schema::hasTable('categories')) {
                $view->with('allCategories', Category::withCount('articles')->orderBy('id')->get());
            } else {
                $view->with('allCategories', collect());
            }
        });
    }
}