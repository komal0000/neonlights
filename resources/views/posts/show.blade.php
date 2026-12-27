<x-layout :title="$post->seo_title ?: $post->title" :description="$post->seo_description ?: $post->excerpt" :image="$post->image"
    :schema="['@type' => 'Article', 'headline' => $post->title, 'image' => media($post->image), 'datePublished' => $post->published_at->toIso8601String(), 'dateModified' => $post->updated_at->toIso8601String(), 'author' => ['@type' => 'Organization', 'name' => setting('site.name')]]">
    <article class="wrap post">
        <nav class="crumbs" aria-label="You are here"><a href="{{ route('home') }}">Home</a><a href="{{ route('posts.index') }}">Blog</a></nav>
        <h1>{{ $post->title }}</h1>
        <p><time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time></p>
        @if ($post->image)<img class="post-image" src="{{ media($post->image) }}" alt="">@endif
        <div class="rich">{!! str($post->body)->sanitizeHtml() !!}</div>
        <x-quote-button />
    </article>
</x-layout>
