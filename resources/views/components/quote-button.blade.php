@props(['product' => null])
<a {{ $attributes->class('button') }} href="{{ route('quote', array_filter(['product' => $product])) }}">Get a quote</a>
