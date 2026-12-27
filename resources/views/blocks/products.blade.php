@php $products = \App\Models\Product::published()->with('category')->where('is_featured', true)->orderBy('category_id')->orderBy('sort')->limit(8)->get(); @endphp
@if ($products->isNotEmpty())
<section class="wrap block">
    <x-block-head :data="$data" />
    <div class="cards">@foreach ($products as $product)<x-product-card :product="$product" />@endforeach</div>
</section>
@endif
