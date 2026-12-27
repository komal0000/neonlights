@php $posts = \App\Models\Post::published()->limit(3)->get(); @endphp
@if ($posts->isNotEmpty())
<section class="wrap block"><x-block-head :data="$data" /><x-post-list :posts="$posts" /></section>
@endif
