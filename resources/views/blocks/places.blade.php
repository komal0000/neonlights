@php
    $groups = \App\Models\Category::findMany(array_column($data['items'] ?? [], 'category_id'))->keyBy('id');
    $places = collect($data['items'] ?? [])->filter(fn ($place) => $groups->has($place['category_id']))->values();
@endphp
@if ($places->isNotEmpty())
<section class="places block" data-places>
    <div class="wrap places-grid">
        <div>
            <h2 data-reveal>{{ $data['title'] }}</h2>
            <div class="places-tabs" role="tablist" aria-label="{{ $data['title'] }}" hidden>
                @foreach ($places as $i => $place)
                    <button type="button" role="tab" id="place-tab-{{ $i }}" aria-controls="place-{{ $i }}" aria-selected="{{ $i ? 'false' : 'true' }}" @if ($i) tabindex="-1" @endif>{{ $place['name'] }}</button>
                @endforeach
            </div>
        </div>
        <div class="places-panels">
            @foreach ($places as $i => $place)
                @php $group = $groups[$place['category_id']]; @endphp
                <div class="place" id="place-{{ $i }}" aria-labelledby="place-tab-{{ $i }}">
                    <div class="place-image">
                        <img class="place-fill" src="{{ media($place['image']) }}" alt="" loading="lazy">
                        <img class="place-dark" src="{{ media($place['image']) }}" alt="" loading="lazy">
                        <img class="place-lit" src="{{ media($place['image']) }}" alt="" loading="lazy">
                    </div>
                    <div class="place-text">
                        <h3>{{ $place['name'] }}</h3>
                        <p>{{ $place['text'] }}</p>
                        <a class="button" href="{{ $group->url() }}">See {{ $group->name }}</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
