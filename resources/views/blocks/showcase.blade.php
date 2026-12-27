@php
    $products = \App\Models\Product::published()->findMany(array_column($data['items'] ?? [], 'product_id'))->keyBy('id');
    $items = collect($data['items'] ?? [])->filter(fn ($item) => $products->has($item['product_id']))->values();
@endphp
@if ($items->isNotEmpty())
<section class="stage" data-scene data-stage style="--count:{{ $items->count() }}">
    <div class="scene-pin">
        <h2 class="wrap stage-title">{{ $data['title'] }}</h2>
        @foreach ($items as $i => $item)
            @php $product = $products[$item['product_id']]; preg_match('/(\d+)\s?W$/', $product->name, $watts); @endphp
            <article class="wrap stage-item">
                <div class="stage-text">
                    @if ($watts)<p class="stage-watts" aria-hidden="true"><span data-count="{{ $watts[1] }}">{{ $watts[1] }}</span>W</p>@endif
                    <h3>{{ $product->name }}</h3>
                    <div class="actions"><x-quote-button :product="$product->slug" /><a class="button light" href="{{ $product->url() }}">See this light</a></div>
                </div>
                <div class="stage-lamp">
                    <div class="lamp" style="--cutout:url('{{ media($item['image']) }}')">
                        <img src="{{ media($item['image']) }}" alt="{{ $product->name }}">
                    </div>
                    <ul class="stage-points">
                        @foreach ($item['points'] ?? [] as $n => $point)<li style="--i:{{ $n }}">{{ $point }}</li>@endforeach
                    </ul>
                </div>
            </article>
        @endforeach
        <div class="wrap stage-nav" hidden>
            @foreach ($items as $item)<button type="button">{{ $products[$item['product_id']]->name }}</button>@endforeach
        </div>
    </div>
</section>
@endif
