<x-layout title="Blog" description="Short guides about choosing and using outdoor lights in Nepal.">
    <div class="wrap page-head"><h1>Lighting guides</h1><p>Short guides about choosing and using lights.</p></div>
    <section class="wrap listing" aria-label="Posts">
        @if ($posts->isEmpty())<p>No posts yet.</p>@else<x-post-list :posts="$posts" />{{ $posts->links() }}@endif
    </section>
</x-layout>
