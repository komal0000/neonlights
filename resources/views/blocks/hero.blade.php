@php $home = request()->routeIs('home'); @endphp
<section class="hero {{ $home ? 'hero-lights' : 'hero-small' }}">
    <img class="hero-image" src="{{ media($data['image']) }}" alt="" fetchpriority="high">
    {{-- The same picture again, uncovered from the near lamps to the far ones. --}}
    @if ($home)<img class="hero-image hero-lit" src="{{ media($data['image']) }}" alt="">@endif
    <div class="wrap hero-text">
        <h1>@foreach (preg_split('/\s+/', trim($data['title'])) as $i => $word)<span class="word"><span style="--i:{{ $i }}">{{ $word }}</span></span> @endforeach</h1>
        @if (! empty($data['text']))<p>{{ $data['text'] }}</p>@endif
        @if (! empty($data['button_label']))
            <div class="actions">
                <a class="button" href="{{ safe_link($data['button_url'] ?? null) }}">{{ $data['button_label'] }}</a>
                @if (! empty($data['second_label']))<a class="button light" href="{{ safe_link($data['second_url'] ?? null) }}">{{ $data['second_label'] }}</a>@endif
            </div>
        @endif
    </div>
</section>
