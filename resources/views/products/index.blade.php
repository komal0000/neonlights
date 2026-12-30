@php
    $main = $category?->parent ?? $category;
    $heading = $term !== '' ? 'Results for "'.$term.'"' : ($category?->name ?? 'All lights');
    $groups = $main ? $main->children : \App\Models\Category::whereNull('parent_id')->orderBy('sort')->get();
@endphp
<x-layout :title="$category?->seo_title ?: $heading" :description="$category?->seo_description ?: $category?->summary" :image="$category?->image">
    <div class="wrap page-head">
        <nav class="crumbs" aria-label="You are here">
            <a href="{{ route('home') }}">Home</a>
            @if ($category || $term !== '')<a href="{{ route('products.index') }}">Products</a>@endif
            @if ($category?->parent)<a href="{{ $category->parent->url() }}">{{ $category->parent->name }}</a>@endif
        </nav>
        <h1>{{ $heading }}</h1>
        @if ($category?->summary)<p>{{ $category->summary }}</p>@endif
    </div>
    <div class="wrap filter">
        @if ($groups->isNotEmpty())
            <nav class="chips" aria-label="Product groups">
                <a href="{{ $main?->url() ?? route('products.index') }}" @if ($category?->is($main) || (! $category && $term === '')) aria-current="page" @endif>All</a>
                @foreach ($groups as $group)<a href="{{ $group->url() }}" @if ($category?->is($group)) aria-current="page" @endif>{{ $group->name }}</a>@endforeach
            </nav>
        @endif
        <form class="search" action="{{ route('products.index') }}" role="search">
            <label for="q" class="sr">Search lights</label>
            <input id="q" type="search" name="q" value="{{ $term }}" placeholder="Search: solar 100W" maxlength="80">
            <button class="button quiet" type="submit">Search</button>
        </form>
    </div>
    <section class="wrap listing" aria-label="Products">
        @if ($pages->isNotEmpty())
            <div class="finder-list found">@foreach ($pages as $page)<a href="{{ $page['url'] }}"><span><strong>{{ $page['title'] }}</strong>{{ $page['note'] }}</span></a>@endforeach</div>
        @endif
        @if ($products->isEmpty() && $pages->isEmpty())
            <div class="empty">
                <h2>No light found</h2>
                <p>Try a shorter word, or ask us. We may still have it.</p>
                <div class="actions"><a class="button" href="{{ route('quote') }}">Ask our team</a><a class="button quiet" href="{{ route('products.index') }}">See all lights</a></div>
            </div>
        @else
            <div class="cards">@foreach ($products as $product)<x-product-card :product="$product" />@endforeach</div>
            {{ $products->links() }}
        @endif
    </section>
</x-layout>
