@props(['title' => null, 'description' => null, 'image' => null, 'schema' => null])
@php
    $site = setting('site.name', config('app.name'));
    $fullTitle = $title ? "$title | $site" : setting('site.seo_title', $site);
    $description = \Illuminate\Support\Str::limit($description ?: setting('site.seo_description', ''), 160);
    $share = media($image ?: setting('site.share_image'));
    $phones = setting('site.phones', []);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $site }}">
    @if ($share)<meta property="og:image" content="{{ $share }}">@endif
    <meta name="theme-color" content="#dee5e4">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- The at-sign stands alone because Blade reads the whole word as a command. --}}
    <script type="application/ld+json">{!! json_encode(['@'.'context' => 'https://schema.org'] + ($schema ?? [
        '@type' => 'Organization', 'name' => $site, 'legalName' => setting('site.company'), 'url' => url('/'),
        'logo' => media(setting('site.logo')), 'telephone' => $phones[0] ?? null, 'email' => setting('site.email'), 'sameAs' => array_column(setting('site.socials', []), 'url'),
    ]), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @if ($analytics = setting('site.analytics_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $analytics }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config',@js($analytics));</script>
    @endif
</head>
<body>
<a class="skip" href="#main">Skip to the content</a>

<header class="top">
    <div class="wrap top-row">
        <a class="logo" href="{{ route('home') }}">
            @if ($logo = media(setting('site.logo')))<img src="{{ $logo }}" alt="{{ $site }}" width="160" height="54">@else{{ $site }}@endif
        </a>
        <button class="menu-button" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
        <nav id="menu" class="menu" aria-label="Main">
            @foreach ($header as $link)
                <a href="{{ safe_link($link['url']) }}" @if (rtrim($link['url'], '/') === '/'.request()->segment(1)) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
            <x-quote-button />
        </nav>
    </div>
</header>

<main id="main">{{ $slot }}</main>

<footer class="foot">
    <div class="wrap foot-grid">
        <div class="foot-about">
            <p>{{ setting('site.footer_text') }}</p>
            <p>
                @foreach ($phones as $phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a><br>@endforeach
                <a href="mailto:{{ setting('site.email') }}">{{ setting('site.email') }}</a>
            </p>
            <p>{{ setting('site.hours') }}</p>
        </div>
        <nav aria-label="Products">
            <h2>Lights</h2>
            @foreach ($groups as $group)<a href="{{ $group->url() }}">{{ $group->name }}</a>@endforeach
        </nav>
        <nav aria-label="Company">
            <h2>Company</h2>
            @foreach ($footer as $link)<a href="{{ safe_link($link['url']) }}">{{ $link['label'] }}</a>@endforeach
        </nav>
        <nav aria-label="Social">
            <h2>Follow us</h2>
            @foreach (setting('site.socials', []) as $social)<a href="{{ safe_link($social['url']) }}" rel="noopener" target="_blank">{{ $social['label'] }}</a>@endforeach
        </nav>
    </div>
    <div class="wrap foot-name" aria-hidden="true">{{ $site }}</div>
    <p class="wrap foot-legal">© {{ date('Y') }} {{ setting('site.company', $site) }}</p>
</footer>

@if (setting('site.whatsapp'))
    <a class="chat" aria-label="Chat with us on WhatsApp" href="{{ whatsapp('Hello, I want to know more about your lights.') }}" rel="noopener" target="_blank">
        <svg viewBox="0 0 24 24" width="32" height="32" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Zm0 18.2c-1.5 0-3-.4-4.200-1.200l-.3-.2-3 .8.8-3-.2-.3A8.200 8.200 0 1 1 12 20.200Zm4.500-6.100c-.2-.1-1.500-.7-1.700-.8s-.4-.1-.6.100-.6.800-.8 1-.3.200-.5.100a6.700 6.700 0 0 1-3.300-2.900c-.3-.4.300-.4.700-1.300 0-.2 0-.3 0-.4l-.8-1.900c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.100-.7.300-.8.800-1.100 1.900-.6 3.200a9.600 9.600 0 0 0 5.300 4.900c1.700.6 2.300.5 2.900.4.700-.1 1.500-.7 1.700-1.300.2-.6.2-1.100.1-1.200 0-.1-.2-.2-.6-.3Z"/></svg>
    </a>
@endif
</body>
</html>
