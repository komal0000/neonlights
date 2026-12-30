<?php

namespace App\Mail;

use App\Models\Meeting;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class MeetingBooked extends Mailable
{
    public function __construct(public Meeting $meeting, public bool $forCompany = false) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: $this->forCompany ? [new Address($this->meeting->email, $this->meeting->name)] : [new Address(setting('site.email'), setting('site.name'))],
            subject: ($this->forCompany ? 'New meeting: '.$this->meeting->name : 'Your meeting with '.setting('site.name')).', '.$this->meeting->starts_at->format('j M Y, g:i A'),
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.meeting');
    }

    /** A calendar file, so one click puts the meeting in a phone or computer calendar. */
    public function attachments(): array
    {
        $utc = fn ($time) => $time->copy()->utc()->format('Ymd\THis\Z');
        $site = addcslashes(setting('site.name'), '\,;'); // iCalendar text must escape these
        $start = $this->meeting->starts_at;
        $ics = implode("\r\n", [
            'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//'.$site.'//Website//EN', 'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:meeting-'.$this->meeting->id.'@'.parse_url(config('app.url'), PHP_URL_HOST),
            'DTSTAMP:'.$utc(now()),
            'DTSTART:'.$utc($start),
            'DTEND:'.$utc($start->copy()->addMinutes(Meeting::MINUTES)),
            'SUMMARY:Video call with '.$site,
            ...($this->meeting->meeting_url ? ['URL:'.$this->meeting->meeting_url] : []),
            'END:VEVENT', 'END:VCALENDAR',
        ])."\r\n";

        return [Attachment::fromData(fn () => $ics, 'meeting.ics')->withMime('text/calendar')];
    }
}
