<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $term = str(is_string($request->query('q')) ? $request->query('q') : '')->trim()->limit(80, '')->toString();

        return $this->listing(null, $term);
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

    private function listing(?Category $category, string $term = ''): View
    {
        $products = Product::published()->with('category')
            ->when($category, fn ($q) => $q->whereIn('category_id', $category->treeIds()))
            ->when($term !== '', fn ($q) => $q->search($term))
            ->orderBy(Category::select('sort')->whereColumn('categories.id', 'products.category_id'))->orderBy('sort')->orderBy('id')
            ->paginate(24)->withQueryString();

        return view('products.index', compact('products', 'category', 'term'));
    }
}
