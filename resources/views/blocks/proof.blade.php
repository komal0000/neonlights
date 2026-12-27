@php $logos = collect($data['items'] ?? [])->contains(fn ($item) => ! empty($item['image'])); @endphp
<section class="proof block {{ $logos ? 'with-logos' : '' }}">
    <div class="wrap proof-grid">
        <div data-reveal>
            <h2>{{ $data['title'] }}</h2>
            @if (! empty($data['image']))<img src="{{ media($data['image']) }}" alt="{{ $data['title'] }}" loading="lazy">@endif
        </div>
        <dl>
            @foreach ($data['items'] ?? [] as $item)
                <div data-reveal>
                    @if (! empty($item['image']))<dd class="cert-logo"><img src="{{ media($item['image']) }}" alt="{{ $item['image_alt'] ?? '' }}" loading="lazy"></dd>@endif
                    <dt>{{ $item['title'] }}</dt><dd>{{ $item['text'] }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
