@php $projects = \App\Models\Project::orderBy('sort')->limit(request()->routeIs('home') ? 3 : 60)->get(); @endphp
@if ($projects->isNotEmpty())
<section class="wrap block">
    <x-block-head :data="$data" />
    <div class="projects">
        @foreach ($projects as $project)
            <article data-reveal>
                @if ($cover = $project->images[0] ?? null)<img src="{{ media($cover) }}" alt="{{ $project->title }}" loading="lazy">@endif
                <h3>{{ $project->title }}</h3>
                <p>{{ collect([$project->place, $project->completed_on?->format('Y')])->filter()->implode(', ') }}</p>
                @if ($project->body)<p>{{ $project->body }}</p>@endif
            </article>
        @endforeach
    </div>
</section>
@endif
