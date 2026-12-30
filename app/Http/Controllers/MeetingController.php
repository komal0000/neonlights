<?php

namespace App\Http\Controllers;

use App\Http\Requests\MeetingRequest;
use App\Mail\MeetingBooked;
use App\Models\Meeting;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class MeetingController extends Controller
{
    public function create(): View
    {
        return view('meeting', ['slots' => Meeting::freeSlots(), 'booked' => session('meeting')]);
    }

    public function store(MeetingRequest $request): RedirectResponse
    {
        // A hidden field people never see, the same as in the quote form.
        if ($request->filled('website')) {
            return redirect()->route('meetings.create');
        }

        $data = $request->safe()->except('slot');
        $refuse = fn (string $field, string $message) => throw ValidationException::withMessages([$field => $message])->redirectTo(route('meetings.create').'#ask');

        // So nobody can fill the calendar: one coming meeting for each email, and a daily limit for one connection (many phones can share one).
        if (Meeting::where('email', $data['email'])->where('starts_at', '>=', now())->exists()) {
            $refuse('email', 'This email already has a meeting. Call us to change the time.');
        }
        if (RateLimiter::hit('meeting:'.$request->ip(), 86400) > 15) {
            $refuse('slot', 'Too many bookings from your connection today. Please call us.');
        }

        try {
            $meeting = Meeting::create([
                ...$data,
                'starts_at' => $request->validated('slot'),
                'meeting_url' => setting('site.meeting_url'), // empty: staff send the link themselves
            ]);
        } catch (UniqueConstraintViolationException) {
            $refuse('slot', 'Someone booked that time a moment ago. Please choose another.');
        }

        // Two mails, so the visitor does not see the company's inbox address. The booking is already saved, so a mail problem is only reported.
        $to = array_filter(['visitor' => $meeting->email, 'company' => setting('site.quote_email')]);
        defer(function () use ($to, $meeting) {
            foreach ($to as $who => $address) {
                try {
                    Mail::to($address)->send(new MeetingBooked($meeting, forCompany: $who === 'company'));
                } catch (Throwable $e) {
                    report($e);
                }
            }
        });

        return redirect()->route('meetings.create')->withFragment('ask')->with('meeting', [
            'when' => $meeting->starts_at->format('l, j F Y, g:i A'), // text: the session cannot keep a date object
            'email' => $meeting->email,
        ]);
    }
}
