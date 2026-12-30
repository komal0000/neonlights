<x-layout title="Get a quote" description="Ask for a price for street, solar, flood and tower lights. Send the place, the number of lights and your phone number.">
    <section class="ask ask-page">
        <div class="wrap ask-grid">
            <div>
                <h1>Get a quote</h1>
                <p>Tell us which light and how many. We call you back with a price. You do not pay anything now.</p>
                <x-contact-lines />
                <p>{{ setting('site.hours') }}</p>
                <p><a class="more" href="{{ route('meetings.create') }}">Book a video call with our team</a></p>
            </div>
            <x-enquiry-form type="quote" :selected="$selected" />
        </div>
    </section>
</x-layout>
