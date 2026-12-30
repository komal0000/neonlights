<x-layout title="Book a meeting" description="Book a free 15 minute video call with our team. Choose a day and a time that suits you.">
    <section class="ask ask-page">
        <div class="wrap ask-grid">
            <div>
                <h1>Book a meeting</h1>
                <p>A free {{ \App\Models\Meeting::MINUTES }} minute video call with our team. Choose a day and a time. Our team sends you the link before the call.</p>
                <ul class="ticks">
                    <li>Choose the right light for your road or building</li>
                    <li>Plan a large order or a tender</li>
                    <li>Ask about installation and repair</li>
                </ul>
                <x-contact-lines />
            </div>
            @if ($booked)
                <div class="booked" id="ask" role="status">
                    <h2>Your meeting is booked</h2>
                    <p><strong>{{ $booked['when'] }}</strong> (Nepal time)</p>
                    <p>We send a confirmation to {{ $booked['email'] }}. Our team sends you the link for the video call before it starts.</p>
                </div>
            @else
                <form class="form" id="ask" method="post" action="{{ route('meetings.store') }}" data-meeting data-day="{{ is_string(old('slot')) ? substr(old('slot'), 0, 10) : '' }}">
                    @csrf
                    <p class="trap" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></p>
                    @if ($errors->any())<p class="form-error wide" role="alert">Please check the marked fields.</p>@endif

                    {{-- The script turns this list into a calendar. Without script the list works. --}}
                    <x-field name="slot" label="Day and time (Nepal time)" class="wide">
                        <select id="slot" name="slot" required @error('slot') aria-invalid="true" aria-describedby="slot-error" @enderror>
                            <option value="">Choose a time</option>
                            @foreach ($slots as $day => $times)
                                <optgroup label="{{ \Illuminate\Support\Carbon::parse($day)->format('l, j F') }}">
                                    @foreach ($times as $time)<option value="{{ $time }}" @selected(old('slot') === $time)>{{ \Illuminate\Support\Carbon::parse($time)->format('g:i A') }}</option>@endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </x-field>
                    <x-field name="name" label="Your name" autocomplete="name" required maxlength="100" />
                    <x-field name="phone" label="Phone number" type="tel" autocomplete="tel" required maxlength="30" />
                    <x-field name="email" label="Email" type="email" autocomplete="email" required maxlength="150" class="wide" />
                    <x-field name="message" label="What do you want to talk about? (you can leave this empty)" class="wide">
                        <textarea id="message" name="message" rows="3" maxlength="3000" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                    </x-field>
                    <button class="button wide" type="submit">Book the meeting</button>
                </form>
            @endif
        </div>
    </section>
</x-layout>
