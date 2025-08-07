<?php

namespace App\Providers;

use App\Models\Book;
use App\Models\category;
use Illuminate\Pagination\Paginator;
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
        //p
        Paginator::useBootstrap();

        View::composer('*', function ($view) {

            $booksFrontend = Book::with(['category'])->paginate(12);
            $FrontendCategories = category::orderBy('name', 'asc')->get();
            $view->with([
                'booksFrontend' => $booksFrontend,
                'FrontendCategories' => $FrontendCategories,
            ]);
        });
    }
}
