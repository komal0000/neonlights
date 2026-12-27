@props(['type' => 'quote', 'selected' => null])
@php
    $quote = $type === 'quote';
    $products = $quote ? \App\Models\Product::published()->with('category')->orderBy('name')->get()->groupBy('category.name')->sortKeys() : collect();
@endphp
<form class="form" id="ask" method="post" action="{{ route('enquiry.store') }}">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    <p class="trap" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></p>
    @if ($errors->any())<p class="form-error wide" role="alert">Please check the marked fields.</p>@endif

    <x-field name="name" label="Your name" autocomplete="name" required maxlength="100" />
    <x-field name="phone" label="Phone number" type="tel" autocomplete="tel" required maxlength="30" />
    @if ($quote)
        <x-field name="product_id" label="Which light?">
            <select id="product_id" name="product_id">
                <option value="">I am not sure yet</option>
                @foreach ($products as $group => $items)
                    <optgroup label="{{ $group }}">
                        @foreach ($items as $item)<option value="{{ $item->id }}" @selected((string) old('product_id') === (string) $item->id || (! old('type') && $selected === $item->slug))>{{ $item->name }}</option>@endforeach
                    </optgroup>
                @endforeach
            </select>
        </x-field>
        <x-field name="quantity" label="How many?" type="number" min="1" max="100000" inputmode="numeric" />
    @endif
    <x-field name="email" label="Email (you can leave this empty)" type="email" autocomplete="email" maxlength="150" class="wide" />
    <x-field name="message" :label="$quote ? 'Place and other details' : 'Your message'" class="wide">
        <textarea id="message" name="message" rows="4" maxlength="3000" @required(! $quote) @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
    </x-field>
    <button class="button wide" type="submit">{{ $quote ? 'Get a quote' : 'Send message' }}</button>
</form>
