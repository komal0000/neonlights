<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());
        Paginator::defaultView('components.pagination');
        Password::defaults(fn () => Password::min(10)->letters()->numbers());

        View::composer('components.layout', function ($view) {
            // A menu link to a page that is switched off must not lead visitors to a 404.
            $hidden = Page::where('is_published', false)->pluck('slug')->map(fn ($slug) => '/'.$slug);
            $links = fn (string $menu) => collect(setting('menu.'.$menu, []))->reject(fn ($link) => $hidden->contains(rtrim($link['url'], '/')));

            $view->with(['header' => $links('header'), 'footer' => $links('footer'), 'groups' => Category::whereNull('parent_id')->with('children')->orderBy('sort')->get()]);
        });
    }
}
