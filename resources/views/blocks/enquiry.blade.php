<section class="ask block">
    <div class="wrap ask-grid">
        <div data-reveal>
            <h2>{{ $data['title'] }}</h2>
            @if (! empty($data['text']))<p>{{ $data['text'] }}</p>@endif
            <x-contact-lines />
            <p>{{ setting('site.hours') }}</p>
            <div class="actions"><a class="button light" href="{{ whatsapp('Hello, I want a price for some lights.') }}" rel="noopener" target="_blank">Ask on WhatsApp</a></div>
        </div>
        <x-enquiry-form :type="$data['type'] ?? 'quote'" />
    </div>
</section>
