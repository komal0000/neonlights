@php
    $facts = collect($product->specs)->take(5)->map(fn ($spec) => $spec['label'].': '.$spec['value'])->implode(', ');
    $sizes = $related->where('category_id', $product->category_id);
    $images = $product->images ?? [];
@endphp
<x-layout :title="$product->seo_title ?: $product->name" :description="$product->seo_description ?: ($product->summary ?: $product->name.'. '.$facts)" :image="$product->image()"
    :schema="['@type' => 'Product', 'name' => $product->name, 'image' => array_map('media', $images), 'description' => $product->summary ?: $facts, 'brand' => ['@type' => 'Brand', 'name' => setting('site.name')], 'category' => $product->category->name]">
    <article class="wrap product">
        <div class="gallery" data-gallery>
            <div class="gallery-main" style="view-transition-name:light-{{ $product->id }}">@if ($images)<img src="{{ media($images[0]) }}" alt="{{ $product->name }}" width="800" height="800">@endif</div>
            @if (count($images) > 1)
                <div class="gallery-thumbs">
                    @foreach ($images as $i => $image)<a href="{{ media($image) }}" @if (! $i) aria-current="true" @endif><img src="{{ media($image) }}" alt="Picture {{ $i + 1 }} of {{ $product->name }}" width="96" height="96"></a>@endforeach
                </div>
            @endif
        </div>
        <div class="product-text">
            <nav class="crumbs" aria-label="You are here">
                <a href="{{ route('products.index') }}">Products</a>
                @if ($product->category->parent)<a href="{{ $product->category->parent->url() }}">{{ $product->category->parent->name }}</a>@endif
                <a href="{{ $product->category->url() }}">{{ $product->category->name }}</a>
            </nav>
            <h1>{{ $product->name }}</h1>
            @if ($product->summary)<p class="lead">{{ $product->summary }}</p>@endif
            <p class="price">{{ setting('site.show_prices') && $product->price ? 'NPR '.number_format($product->price) : 'Ask for a price' }}</p>
            <div class="actions">
                <x-quote-button :product="$product->slug" />
                <a class="button quiet" href="{{ whatsapp('Hello, I want a price for: '.$product->name.' '.$product->url()) }}" rel="noopener" target="_blank">Ask on WhatsApp</a>
            </div>
            @if ($product->features)
                <h2>Good to know</h2>
                <ul class="ticks">@foreach ($product->features as $feature)<li>{{ $feature }}</li>@endforeach</ul>
            @endif
            @if ($product->datasheet)<p><a class="more" href="{{ media($product->datasheet) }}" target="_blank">Open the data sheet (PDF)</a></p>@endif
        </div>
    </article>
    @if ($product->specs || $product->description)
        <section class="details block">
            <div class="wrap details-grid">
                @if ($product->specs)
                    <div>
                        <h2>Technical details</h2>
                        <table>@foreach ($product->specs as $spec)<tr><th scope="row">{{ $spec['label'] }}</th><td>{{ $spec['value'] }}</td></tr>@endforeach</table>
                    </div>
                @endif
                @if ($product->description)<div><h2>About this light</h2><div class="rich">{!! str($product->description)->sanitizeHtml() !!}</div></div>@endif
            </div>
        </section>
    @endif
    @if ($related->isNotEmpty())
        <section class="wrap block">
            <x-block-head :data="['title' => $sizes->isNotEmpty() ? 'Other sizes and models' : 'You may also need']" />
            <div class="cards">@foreach ($related as $item)<x-product-card :product="$item" />@endforeach</div>
        </section>
    @endif
</x-layout>
