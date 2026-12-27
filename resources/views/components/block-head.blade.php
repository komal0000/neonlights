@props(['data'])
<div class="block-head" data-reveal>
    <h2>{{ $data['title'] }}</h2>
    @if (! empty($data['text']))<p>{{ $data['text'] }}</p>@endif
    {{ $slot }}
</div>
