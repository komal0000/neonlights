<x-layout title="Thank you">
    <div class="wrap page-head message">
        <h1>Thank you. We got it.</h1>
        <p>Our team calls you back in opening hours: {{ setting('site.hours') }}. In a hurry? Call {{ setting('site.phones.0') }}.</p>
        <div class="actions"><a class="button" href="{{ route('products.index') }}">See more lights</a><a class="button quiet" href="{{ whatsapp('Hello, I just sent a request on your website.') }}" rel="noopener" target="_blank">Write on WhatsApp</a></div>
    </div>
</x-layout>
