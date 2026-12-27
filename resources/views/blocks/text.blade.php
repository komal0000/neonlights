@php
    // A long text gets a list of its headings, so people can jump to the part they need.
    $headings = [];
    $body = preg_replace_callback('#<h2[^>]*>(.*?)</h2>#s', function ($match) use (&$headings) {
        $headings[] = html_entity_decode(strip_tags($match[1]), ENT_QUOTES | ENT_HTML5);

        return '<h2 id="part-'.count($headings).'">'.$match[1].'</h2>';
    }, (string) str($data['body'] ?? '')->sanitizeHtml());
@endphp
<section class="wrap text-block {{ count($headings) > 3 ? 'with-contents' : '' }}">
    @if (count($headings) > 3)
        <nav class="contents" aria-label="On this page">
            <p>On this page</p>
            <ul>@foreach ($headings as $heading)<li><a href="#part-{{ $loop->iteration }}">{{ $heading }}</a></li>@endforeach</ul>
        </nav>
    @endif
    <div class="rich">{!! $body !!}</div>
</section>
