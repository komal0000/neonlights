@props(['product'])
@php $power = collect($product->specs)->first(fn ($spec) => in_array($spec['label'], ['Power', 'Available power']))['value'] ?? null; @endphp
<a class="card" data-reveal href="{{ $product->url() }}">
    <span class="card-image" style="view-transition-name:light-{{ $product->id }}">@if ($product->image())<img src="{{ media($product->image()) }}" alt="" loading="lazy" width="400" height="400">@endif</span>
    <span class="card-name">{{ $product->name }}</span>
    <span class="card-note">
        {{ $product->category->name }}@if ($power && ! str_contains($product->name, str_replace(' ', '', $power))), {{ $power }}@endif
        @if (setting('site.show_prices') && $product->price)<strong>NPR {{ number_format($product->price) }}</strong>@endif
    </span>
</a>
