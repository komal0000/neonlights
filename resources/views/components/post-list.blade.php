@props(['posts'])
<div class="posts">
    @foreach ($posts as $post)
        <a href="{{ route('posts.show', $post->slug) }}" data-reveal>
            @if ($post->image)<img src="{{ media($post->image) }}" alt="" loading="lazy">@endif
            <span><strong>{{ $post->title }}</strong><span>{{ $post->excerpt }}</span><time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time></span>
        </a>
    @endforeach
</div>
