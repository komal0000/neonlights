@php $services = \App\Models\Service::orderBy('sort')->get(); @endphp
@if ($services->isNotEmpty())
<section class="proof block">
    <div class="wrap proof-grid">
        <div data-reveal><h2>{{ $data['title'] }}</h2>@if (! empty($data['text']))<p>{{ $data['text'] }}</p>@endif</div>
        <dl>
            @foreach ($services as $service)
                <div data-reveal>
                    <dt>{{ $service->title }}</dt>
                    <dd>{!! nl2br(e($service->body)) !!}@if ($service->image)<img src="{{ media($service->image) }}" alt="" loading="lazy">@endif</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
@endif
