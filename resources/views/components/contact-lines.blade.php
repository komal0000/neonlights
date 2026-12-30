<p class="contact-lines">
    @foreach (setting('site.phones', []) as $phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a>@endforeach
    @if (setting('site.whatsapp'))<a href="{{ whatsapp('Hello, I have a question about your lights.') }}" rel="noopener" target="_blank">Write on WhatsApp</a>@endif
    <a href="mailto:{{ setting('site.email') }}">{{ setting('site.email') }}</a>
</p>
