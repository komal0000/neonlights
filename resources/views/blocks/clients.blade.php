@php $clients = \App\Models\Client::orderBy('sort')->get(); @endphp
@if ($clients->isNotEmpty())
<section class="wrap block">
    <x-block-head :data="$data" />
    <ul class="clients">
        @foreach ($clients as $client)
            <li>@if ($client->url)<a href="{{ safe_link($client->url) }}" rel="noopener" target="_blank">@endif<img src="{{ media($client->logo) }}" alt="{{ $client->name }}" loading="lazy">@if ($client->url)</a>@endif</li>
        @endforeach
    </ul>
</section>
@endif
