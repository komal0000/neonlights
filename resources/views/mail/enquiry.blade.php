{{-- Plain text mail: nothing here is read as HTML, so escaping would only show &amp; to staff. --}}
{!! $enquiry->type === 'quote' ? 'New quote request' : 'New website message' !!}

Name: {!! $enquiry->name !!}
Phone: {!! $enquiry->phone !!}
Email: {!! $enquiry->email ?: '-' !!}
@if ($enquiry->type === 'quote')
Product: {!! $enquiry->product_name ?: '-' !!}
Quantity: {!! $enquiry->quantity ?: '-' !!}
@endif

{!! $enquiry->message ?: '(no message)' !!}

Open the admin panel: {!! url('/admin') !!}
