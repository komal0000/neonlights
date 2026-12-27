@php
    $reviews = \App\Models\Testimonial::orderBy('sort')->limit(24)->get();
    [$quotes, $ratings] = $reviews->partition(fn ($item) => filled($item->quote));
    $score = setting('site.google_rating');
@endphp
@if ($reviews->isNotEmpty())
<section class="wrap block">
    <x-block-head :data="$data" />
    @if ($score)
        <p class="score">
            <strong>{{ $score }}</strong>
            <span><x-stars :rating="$score" />@if ($count = setting('site.google_count')) {{ $count }} reviews on Google @endif</span>
            @if ($link = setting('site.google_link'))<a class="more" href="{{ safe_link($link) }}" rel="noopener" target="_blank">Read them on Google</a>@endif
        </p>
    @endif
    <div class="quotes">
        @foreach ($quotes as $item)
            <figure data-reveal>
                @if ($item->rating)<x-stars :rating="$item->rating" />@endif
                <blockquote>{{ $item->quote }}</blockquote>
                <figcaption>@if ($item->image)<img src="{{ media($item->image) }}" alt="" loading="lazy" width="56" height="56">@endif<span><strong>{{ $item->name }}</strong>{{ $item->company }}</span></figcaption>
            </figure>
        @endforeach
    </div>
    @if ($ratings->isNotEmpty())
        <ul class="ratings">
            @foreach ($ratings as $item)<li><strong>{{ $item->name }}</strong>@if ($item->rating)<x-stars :rating="$item->rating" />@endif</li>@endforeach
        </ul>
    @endif
</section>
@endif
