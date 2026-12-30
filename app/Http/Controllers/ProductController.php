<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        return $this->listing(null, $this->term($request));
    }

    /** What the search in the header shows while a visitor types. */
    public function suggest(Request $request): JsonResponse
    {
        $term = $this->term($request);
        if (mb_strlen($term) < 2) {
            return response()->json([]);
        }

        return response()->json(
            Product::published()->search($term)->with('category')->orderBy('sort')->orderBy('id')->limit(6)->get()
                ->map(fn (Product $product) => ['title' => $product->name, 'note' => $product->category->name, 'url' => $product->url(), 'image' => media($product->image())])
                ->concat($this->pages($term)->take(3))
        );
    }

    public function category(Category $category): View
    {
        return $this->listing($category);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_published, 404);
        $product->load('category.parent');

        $group = $product->category->parent ?? $product->category;
        $related = Product::published()->with('category')->whereKeyNot($product->id)
            ->whereIn('category_id', $group->treeIds())
            ->orderByRaw('category_id = ? desc', [$product->category_id])->orderBy('sort')->limit(4)->get();

        return view('products.show', compact('product', 'related'));
    }

    private function term(Request $request): string
    {
        return str(is_string($request->query('q')) ? $request->query('q') : '')->trim()->limit(80, '')->toString();
    }

    /** Pages, services and blog posts with every word in their title. */
    private function pages(string $term): Collection
    {
        $words = preg_split('/\s+/', mb_strtolower($term), -1, PREG_SPLIT_NO_EMPTY);
        $pages = Page::published()->where('slug', '!=', 'home')->get(['title', 'slug']);

        return $pages->toBase()->map(fn (Page $page) => ['title' => $page->title, 'note' => 'Page', 'url' => url($page->slug)])
            ->concat($pages->contains('slug', 'services') ? Service::pluck('title')->map(fn (string $title) => ['title' => $title, 'note' => 'Service', 'url' => url('services')]) : [])
            ->concat(Post::published()->get(['title', 'slug'])->map(fn (Post $post) => ['title' => $post->title, 'note' => 'Blog', 'url' => route('posts.show', $post->slug)]))
            ->filter(fn (array $item) => collect($words)->every(fn (string $word) => str_contains(mb_strtolower($item['title']), $word)))
            ->unique('title')->values();
    }

    private function listing(?Category $category, string $term = ''): View
    {
        $products = Product::published()->with('category')
            ->when($category, fn ($q) => $q->whereIn('category_id', $category->treeIds()))
            ->when($term !== '', fn ($q) => $q->search($term))
            ->orderBy(Category::select('sort')->whereColumn('categories.id', 'products.category_id'))->orderBy('sort')->orderBy('id')
            ->paginate(24)->withQueryString();

        $pages = $term !== '' ? $this->pages($term) : collect();

        return view('products.index', compact('products', 'category', 'term', 'pages'));
    }
}
