<p class="contact-lines">
    @foreach (setting('site.phones', []) as $phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a>@endforeach
    <a href="mailto:{{ setting('site.email') }}">{{ setting('site.email') }}</a>
</p>
