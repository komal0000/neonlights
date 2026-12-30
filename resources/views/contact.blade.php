<x-layout title="Contact" description="Call, write or visit us in Biratnagar and Kathmandu.">
    <section class="ask ask-page">
        <div class="wrap ask-grid">
            <div>
                <h1>Contact us</h1>
                <p>Call us, write on WhatsApp, or send a message here.</p>
                <x-contact-lines />
                <p>{{ setting('site.hours') }}</p>
                <p><a class="more" href="{{ route('meetings.create') }}">Book a video call with our team</a></p>
            </div>
            <x-enquiry-form type="contact" />
        </div>
    </section>
    @if ($offices = setting('site.offices', []))
        <section class="wrap block">
            <x-block-head :data="['title' => 'Visit us']" />
            <div class="offices">
                @foreach ($offices as $office)
                    <address>
                        <iframe src="{{ map_embed($office) }}" title="Map: {{ $office['name'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                        <h3>{{ $office['name'] }}</h3>
                        <p>{{ $office['address'] }}</p>
                        @if (! empty($office['phone']))<a href="tel:{{ preg_replace('/[^0-9+]/', '', $office['phone']) }}">{{ $office['phone'] }}</a>@endif
                        @if (! empty($office['email']))<a href="mailto:{{ $office['email'] }}">{{ $office['email'] }}</a>@endif
                        @if (! empty($office['map']))<a class="more" href="{{ safe_link($office['map']) }}" rel="noopener" target="_blank">Open in Google Maps</a>@endif
                    </address>
                @endforeach
            </div>
        </section>
    @endif
</x-layout>
