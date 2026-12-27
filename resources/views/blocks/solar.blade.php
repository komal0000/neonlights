@php $steps = array_slice($data['steps'] ?? [], 0, 3); @endphp
<section class="solar" data-scene data-solar>
    <div class="scene-pin">
        <div class="skies" aria-hidden="true">
            @foreach (['day', 'evening', 'night'] as $sky)<img class="sky-{{ $sky }}" src="/images/solar/{{ $sky }}.webp" alt="" width="1920" height="1200" loading="lazy">@endforeach
        </div>
        <div class="solar-lamp" aria-hidden="true">
            <span class="solar-pole"></span>
            <span class="solar-beam"></span>
            <img class="solar-body" src="/images/solar/light.webp" alt="" width="875" height="432" loading="lazy">
            <span class="solar-shine"></span>
            <img class="solar-on" src="/images/solar/light-on.webp" alt="" width="1275" height="832" loading="lazy">
        </div>
        <div class="wrap solar-text">
            <h2>{{ $data['title'] }}</h2>
            <ol>
                @foreach ($steps as $step)<li><h3>{{ $step['title'] }}</h3><p>{{ $step['text'] }}</p></li>@endforeach
            </ol>
            <div class="charge" aria-hidden="true"><span>Battery</span><span class="charge-number"></span><i></i></div>
            @if (! empty($data['button_label']))<a class="button" href="{{ safe_link($data['button_url'] ?? null) }}">{{ $data['button_label'] }}</a>@endif
        </div>
    </div>
</section>
