<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([route('home'), route('products.index'), route('quote'), route('contact'), route('meetings.create'), route('posts.index')])
            ->concat(Page::published()->where('slug', '!=', 'home')->pluck('slug')->map(fn ($slug) => url($slug)))
            ->concat(Category::all()->map->url())
            ->concat(Product::published()->get()->map->url())
            ->concat(Post::published()->pluck('slug')->map(fn ($slug) => route('posts.show', $slug)));

        return response()->view('sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }
}
