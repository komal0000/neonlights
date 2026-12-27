@php
    $groups = \App\Models\Category::whereNull('parent_id')->with('children')->orderBy('sort')->get();
    $counts = \App\Models\Product::published()->selectRaw('category_id, count(*) as total')->groupBy('category_id')->pluck('total', 'category_id');
@endphp
<section class="wrap block">
    <x-block-head :data="$data"><a class="more" href="{{ route('products.index') }}">See all lights</a></x-block-head>
    <div class="groups">
        @foreach ($groups as $group)
            @php $total = collect($group->treeIds())->sum(fn ($id) => $counts[$id] ?? 0); @endphp
            @continue($total === 0)
            <a class="group" href="{{ $group->url() }}" data-reveal>
                <span class="group-text">
                    <strong>{{ $group->name }}</strong>
                    <span>{{ $group->summary }}</span>
                </span>
                @if ($group->image)<img src="{{ media($group->image) }}" alt="" loading="lazy" width="500" height="500">@endif
            </a>
        @endforeach
    </div>
</section>
