{{-- Plain text mail: nothing here is read as HTML. What the visitor typed goes only to the company: anyone can type a stranger's address, so that mail must not carry free text. --}}
@if ($forCompany)
New meeting from the website

Name: {!! $meeting->name !!}
Phone: {!! $meeting->phone !!}
Email: {!! $meeting->email !!}
@else
Hello,

Your video call with {!! setting('site.name') !!} is booked.
@endif

When: {!! $meeting->starts_at->format('l, j F Y, g:i A') !!} (Nepal time), {!! \App\Models\Meeting::MINUTES !!} minutes
@if ($meeting->meeting_url)
Join here: {!! $meeting->meeting_url !!}
@elseif ($forCompany)
Send the visitor a video call link before this time.
@else
Our team sends you the link for the video call before it starts.
@endif

@if ($forCompany)
{!! $meeting->message ?: '(no message)' !!}

Open the admin panel: {!! url('/admin/meetings') !!}
@else
The attached file adds the call to your calendar.
To change the time, reply to this mail or call {!! setting('site.phones.0') !!}.
@endif
