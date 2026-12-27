@php $faqs = \App\Models\Faq::published()->orderBy('sort')->get(); @endphp
@if ($faqs->isNotEmpty())
<section class="faqs block">
    <div class="wrap faqs-grid">
        <div data-reveal>
            <h2>{{ $data['title'] }}</h2>
            <p>{{ ($data['text'] ?? null) ?: 'Another question? Our team answers on WhatsApp.' }}</p>
            <a class="button quiet" href="{{ whatsapp('Hello, I have a question about your lights.') }}" rel="noopener" target="_blank">Ask on WhatsApp</a>
        </div>
        <div>
            @foreach ($faqs as $faq)
                <details @if ($loop->first) open @endif><summary>{{ $faq->question }}</summary><p>{!! nl2br(e($faq->answer)) !!}</p></details>
            @endforeach
        </div>
    </div>
</section>
@endif
