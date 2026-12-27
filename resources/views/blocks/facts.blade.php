<section class="facts" aria-label="Key numbers">
    <dl class="wrap">
        @foreach ($data['items'] ?? [] as $item)
            <div><dt>{{ $item['label'] }}</dt><dd><span data-count>{{ $item['value'] }}</span></dd></div>
        @endforeach
    </dl>
</section>
