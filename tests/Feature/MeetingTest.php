<?php

namespace Tests\Feature;

use App\Filament\Resources\Meetings\Pages\ManageMeetings;
use App\Mail\MeetingBooked;
use App\Models\Meeting;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class MeetingTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = ContentSeeder::class;

    private const BOOKING = ['slot' => '2026-12-07 10:30', 'name' => 'Sita Rai', 'phone' => '9800000000', 'email' => 'sita@example.org', 'message' => 'Lights for our school'];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-07 08:00'); // a Monday, Nepal time
        Mail::fake();
    }

    private function setSite(array $values): void
    {
        Setting::find('site')->update(['value' => [...Setting::group('site'), ...$values]]);
    }

    public function test_a_free_time_can_be_booked_once(): void
    {
        $this->setSite(['quote_email' => 'team@example.com']);
        $this->get('/book-a-meeting')->assertOk()->assertSee('value="2026-12-07 10:30"', false);

        $this->post('/book-a-meeting', self::BOOKING)->assertRedirect('/book-a-meeting#ask')->assertSessionHas('meeting.when', 'Monday, 7 December 2026, 10:30 AM');
        $meeting = Meeting::sole();
        $this->assertNull($meeting->meeting_url);
        $this->withSession(['meeting' => json_decode(json_encode(session('meeting')), true)])->get('/book-a-meeting')->assertSee('Your meeting is booked')->assertSee('Monday, 7 December 2026, 10:30 AM')->assertSee('Our team sends you the link')->assertDontSee('meet.jit.si');

        // The visitor's mail does not repeat the message; the company's mail does and answers go to the visitor.
        Mail::assertSent(MeetingBooked::class, fn ($mail) => $mail->hasTo('sita@example.org') && ! str_contains($mail->render(), 'our school') && ! str_contains($mail->render(), 'Sita') && ! str_contains($mail->render(), 'Join here') && str_contains($mail->render(), 'Our team sends you the link'));
        Mail::assertSent(MeetingBooked::class, fn ($mail) => $mail->hasTo('team@example.com') && $mail->hasReplyTo('sita@example.org') && str_contains($mail->render(), 'our school'));

        $this->get('/book-a-meeting')->assertDontSee('value="2026-12-07 10:30"', false);
        $this->post('/book-a-meeting', [...self::BOOKING, 'email' => 'ram@example.org'])->assertSessionHasErrors('slot');
        $this->post('/book-a-meeting', [...self::BOOKING, 'slot' => '2026-12-07 11:00'])->assertSessionHasErrors('email')->assertRedirect('/book-a-meeting#ask');
        $this->assertSame(1, Meeting::count());
    }

    public function test_the_calendar_file_has_the_right_time(): void
    {
        $meeting = Meeting::create(['starts_at' => '2026-12-07 10:30', 'name' => 'A', 'phone' => '1', 'email' => 'a@example.org', 'meeting_url' => 'https://meet.example/x']);

        $ics = (new MeetingBooked($meeting))->attachments()[0]->attachWith(fn () => null, fn ($data) => $data());
        $this->assertStringContainsString("DTSTART:20261207T044500Z\r\nDTEND:20261207T050000Z", $ics);
    }

    public function test_closed_past_and_bad_times_are_refused(): void
    {
        foreach (['2026-12-12 10:00', '2026-12-07 08:45', '2026-12-07 10:15', '2027-03-01 10:00'] as $slot) { // Saturday, too soon, not a slot, too far
            $this->post('/book-a-meeting', [...self::BOOKING, 'slot' => $slot])->assertSessionHasErrors('slot');
        }
        $this->post('/book-a-meeting', ['slot' => ['x'], 'name' => ''])->assertSessionHasErrors(['slot', 'name', 'phone', 'email']);
        $this->assertSame(0, Meeting::count());
    }

    public function test_robots_cannot_book_and_one_connection_has_a_limit(): void
    {
        $this->post('/book-a-meeting', [...self::BOOKING, 'website' => 'http://spam'])->assertRedirect('/book-a-meeting');
        $this->assertSame(0, Meeting::count());

        RateLimiter::increment('meeting:127.0.0.1', 86400, 14);
        $this->post('/book-a-meeting', self::BOOKING)->assertSessionHasNoErrors();
        $this->post('/book-a-meeting', [...self::BOOKING, 'slot' => '2026-12-07 11:00', 'email' => 'b@example.org'])->assertSessionHasErrors('slot');
        $this->assertSame(1, Meeting::count());
    }

    public function test_the_company_room_is_used_when_set(): void
    {
        $this->setSite(['meeting_url' => 'https://meet.google.com/abc-defg-hij']);
        $this->post('/book-a-meeting', self::BOOKING);

        $this->assertSame('https://meet.google.com/abc-defg-hij', Meeting::sole()->meeting_url);
        $this->get('/book-a-meeting')->assertDontSee('meet.google.com');
        Mail::assertSent(MeetingBooked::class, fn ($mail) => $mail->hasTo('sita@example.org') && str_contains($mail->render(), 'Join here: https://meet.google.com/abc-defg-hij'));
    }

    public function test_staff_see_the_meeting(): void
    {
        $this->post('/book-a-meeting', self::BOOKING);
        $this->actingAs(User::factory()->create()->refresh());

        Livewire::test(ManageMeetings::class)->assertCanSeeTableRecords(Meeting::all())
            ->mountTableAction('view', Meeting::sole())->assertMountedActionModalSee('Lights for our school');
    }

    public function test_the_header_search_finds_lights_and_pages(): void
    {
        $lights = $this->getJson('/search/suggest?q=solar')->assertOk()->json();
        $this->assertNotEmpty($lights);
        $this->assertSame(['title', 'note', 'url', 'image'], array_keys($lights[0]));
        $this->getJson('/search/suggest?q=warranty')->assertJsonFragment(['title' => 'Warranty policy', 'url' => url('warranty-policy')]);
        $this->getJson('/search/suggest?q=policy+warranty')->assertJsonFragment(['title' => 'Warranty policy']);
        $this->get('/products?q=warranty')->assertSee(url('warranty-policy').'"><span>', false)->assertDontSee('No light found');

        foreach (['q=x', 'q=%25%25', 'q[]=solar', ''] as $query) {
            $this->getJson('/search/suggest?'.$query)->assertOk()->assertExactJson([]);
        }
        Page::firstWhere('slug', 'warranty-policy')->update(['is_published' => false]);
        $this->getJson('/search/suggest?q=warranty')->assertJsonMissing(['title' => 'Warranty policy']);
    }

    public function test_typing_in_the_search_does_not_use_up_the_form_limit(): void
    {
        foreach (range(1, 8) as $i) {
            $this->getJson('/search/suggest?q=solar')->assertOk();
        }
        $this->post('/enquiry', ['type' => 'quote', 'name' => 'A', 'phone' => '9800000000'])->assertRedirect('/thank-you');
    }
}
