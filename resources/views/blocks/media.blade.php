<section class="media block {{ ($data['side'] ?? 'right') === 'left' ? 'media-left' : '' }}">
    <div class="wrap media-grid">
        <div data-reveal>
            <h2>{{ $data['title'] }}</h2>
            <div class="rich">{!! str($data['body'] ?? '')->sanitizeHtml() !!}</div>
            @if (! empty($data['button_label']))<a class="button quiet" href="{{ safe_link($data['button_url'] ?? null) }}">{{ $data['button_label'] }}</a>@endif
        </div>
        <div class="media-image" data-reveal><img src="{{ media($data['image']) }}" alt="" loading="lazy"></div>
    </div>
</section>
