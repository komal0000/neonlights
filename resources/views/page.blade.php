@php $blocks = $page->blocks ?? []; @endphp
<x-layout :title="$page->seo_title ?: ($page->slug === 'home' ? null : $page->title)" :description="$page->seo_description">
    @if (($blocks[0]['type'] ?? null) !== 'hero')
        <div class="wrap page-head"><h1>{{ $page->title }}</h1></div>
    @endif
    @foreach ($blocks as $block)
        @includeIf('blocks.'.$block['type'], ['data' => $block['data']])
    @endforeach
</x-layout>
