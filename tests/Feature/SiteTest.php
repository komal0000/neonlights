<?php

namespace Tests\Feature;

use App\Mail\EnquiryReceived;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Redirect;
use App\Models\Setting;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = ContentSeeder::class;

    private function setSite(array $values): void
    {
        Setting::find('site')->update(['value' => [...Setting::group('site'), ...$values]]);
    }

    public function test_call_now_number_and_tab_icon_come_from_the_admin_panel(): void
    {
        $this->get('/')->assertSee('href="tel:9802025849"', false)->assertSee('favicon.png', false);
        $this->setSite(['call_number' => '+977 9800-000000', 'favicon' => 'media/uploads/icon.png']);
        $this->get('/')->assertSee('href="tel:+9779800000000"', false)->assertSee('class="dial" href="tel:+9779800000000"', false)->assertSee('media/uploads/icon.png', false)->assertDontSee('favicon.png', false);
    }

    public function test_every_public_page_opens(): void
    {
        $urls = collect(['/', '/products', '/quote', '/contact', '/book-a-meeting', '/blog', '/sitemap.xml', '/thank-you'])
            ->concat(Page::published()->where('slug', '!=', 'home')->pluck('slug')->map(fn ($s) => '/'.$s))
            ->concat(Category::all()->map->url())
            ->concat(Product::all()->map->url())
            ->concat(Post::pluck('slug')->map(fn ($s) => '/blog/'.$s));

        $this->assertCount(43, Product::all());
        $urls->each(fn ($url) => $this->get($url)->assertOk());
    }

    public function test_every_old_address_leads_to_a_real_page(): void
    {
        foreach (Redirect::all() as $old) {
            $this->get('/'.$old->from)->assertStatus(301)->assertRedirect($old->to);
            $this->get($old->to)->assertOk();
        }
    }

    public function test_running_the_import_again_keeps_staff_changes(): void
    {
        Product::firstWhere('slug', 'street-light-50w')->update(['name' => 'Changed by staff', 'slug' => 'new-address']);
        Product::firstWhere('slug', 'tower-light-4')->delete();
        $this->seed(ContentSeeder::class);

        $this->assertDatabaseHas('products', ['name' => 'Changed by staff']);
        $this->assertSame(42, Product::count());
    }

    public function test_search_finds_products_by_all_words(): void
    {
        $this->get('/products?q=solar+100w')->assertOk()->assertSee('Semi Integrated Solar Light 2 In 1 100W')->assertDontSee('Tower Light 150W</span>', false);
        $this->get('/products?q=%25')->assertOk()->assertSee('No light found');
        $this->get('/products?q[]=x')->assertSuccessful();
    }

    public function test_hidden_content_is_not_public(): void
    {
        $product = Product::first();
        $product->update(['is_published' => false]);
        $this->get($product->url())->assertNotFound();
        $this->get('/products')->assertDontSee($product->url().'"', false);

        $this->get('/projects')->assertNotFound();
        $this->get('/')->assertDontSee('href="/projects"', false)->assertDontSee('Finished projects');

        Post::first()->update(['published_at' => now()->addDay()]);
        $this->get('/blog/'.Post::first()->slug)->assertNotFound();
    }

    public function test_a_long_text_lists_its_headings(): void
    {
        $this->get('/warranty-policy')->assertOk()->assertSee('<a href="#part-1">Warranty Duration</a>', false)->assertSee('<h2 id="part-1">', false)->assertSee('Make a warranty claim');
        $this->get('/privacy-policy')->assertOk()->assertSee('Om Bijay Engineering')->assertDontSee('register for an Account');
        $this->get('/about')->assertOk()->assertSee('100,000+')->assertSee('Light that respects nature');
    }

    public function test_home_and_about_show_the_certificate_logos(): void
    {
        foreach (['/', '/about'] as $url) {
            foreach (['iso-9001-2015', 'nast-seal', 'rohs'] as $logo) {
                $this->get($url)->assertSee("media/certificates/$logo.webp", false);
                $this->assertFileExists(public_path("media/certificates/$logo.webp"));
            }
        }
    }

    public function test_old_tag_pages_and_street_light_text_are_kept(): void
    {
        $this->get('/product-tag/flood-light')->assertRedirect('/products/flood-lights')->assertStatus(301);
        $this->get('/category/uncategorized')->assertRedirect('/blog');
        $this->get('/products/ac-street-lights')->assertOk()->assertSee('Built for the weather in Nepal');
        $this->get('/')->assertSee('Which street lights do you have?');
    }

    public function test_the_contact_page_shows_a_map_for_each_office(): void
    {
        $this->get('/contact')->assertOk()->assertSee('q=26.4426422%2C87.2864173', false)->assertSee('q=27.7239578%2C85.298115', false);
        $this->assertStringContainsString('q=27.7239578%2C85.298115', map_embed(['address' => 'x', 'map' => 'https://www.google.com/maps/place/A/@27.72,85.29,17z/data=!8m2!3d27.7239578!4d85.298115!16s']));
        $this->assertStringContainsString('q=Banasthali%2C+Kathmandu', map_embed(['address' => 'Banasthali, Kathmandu', 'map' => null]));
    }

    public function test_the_product_stage_skips_hidden_products(): void
    {
        $this->get('/')->assertSee('media/showcase/tower-light.webp', false);
        Product::firstWhere('slug', 'tower-light-4')->update(['is_published' => false]);
        $this->get('/')->assertOk()->assertDontSee('media/showcase/tower-light.webp', false)->assertSee('media/showcase/street-light.webp', false);
    }

    public function test_adding_a_project_shows_it_on_the_home_page(): void
    {
        Project::create(['title' => 'Bus park lights', 'place' => 'Itahari', 'images' => ['media/site/avenue.webp']]);

        $this->get('/')->assertSee('Finished projects')->assertSee('Bus park lights');
    }

    public function test_home_shows_the_google_reviews(): void
    {
        $this->get('/')->assertSee('Best quality high brightness')->assertSee('Saloni Electric')->assertSee('15 reviews on Google')->assertDontSee('ombijay engg');
        $this->setSite(['google_rating' => null]);
        $this->get('/')->assertOk()->assertDontSee('reviews on Google');
    }

    public function test_the_quote_button_shows_only_where_people_are_ready_to_ask(): void
    {
        // Menu, banner, four lights on the stage and the form.
        $this->assertSame(7, preg_match_all('~>Get a quote</(?:a|button)>~', $this->get('/')->getContent()));
        $this->get('/')->assertSee('/quote?product=street-light-50w', false);
    }

    public function test_a_quote_request_is_saved_and_mailed(): void
    {
        Mail::fake();
        $this->setSite(['quote_email' => 'sales@example.com']);
        $product = Product::firstWhere('slug', 'street-light-50w');

        $this->post('/enquiry', ['type' => 'quote', 'name' => 'Sita & Co', 'phone' => '+977 9800000000', 'product_id' => $product->id, 'quantity' => 20])
            ->assertRedirect('/thank-you');

        $this->assertDatabaseHas('enquiries', ['name' => 'Sita & Co', 'product_name' => $product->name, 'quantity' => 20, 'status' => 'new']);
        Mail::assertSent(EnquiryReceived::class, fn ($mail) => $mail->hasTo('sales@example.com') && str_contains($mail->render(), 'Sita & Co'));
    }

    public function test_bad_or_automatic_forms_are_not_saved(): void
    {
        $this->post('/enquiry', ['type' => 'quote', 'name' => '', 'phone' => 'abc'])->assertSessionHasErrors(['name', 'phone']);
        $this->post('/enquiry', ['type' => 'contact', 'name' => 'A', 'phone' => '9800000000'])->assertSessionHasErrors('message');
        $this->post('/enquiry', ['type' => 'quote', 'name' => 'Bot', 'phone' => '9800000000', 'website' => 'http://spam'])->assertRedirect('/thank-you');
        $this->from('/about')->post('/enquiry', ['type' => 'contact'])->assertRedirect(url('/about').'#ask');
        $this->get('/quote?product[]=x')->assertOk();
        $this->assertSame(0, Enquiry::count());
    }

    public function test_the_form_has_a_send_limit(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/enquiry', ['type' => 'quote', 'name' => 'A', 'phone' => '9800000000'])->assertRedirect();
        }
        $this->post('/enquiry', ['type' => 'quote', 'name' => 'A', 'phone' => '9800000000'])->assertTooManyRequests();
    }

    public function test_prices_show_only_when_switched_on(): void
    {
        $product = Product::whereNotNull('price')->first();
        $price = 'NPR '.number_format($product->price);

        $this->get($product->url())->assertDontSee($price)->assertSee('Ask for a price');
        $this->setSite(['show_prices' => true]);
        $this->get($product->url())->assertSee($price);
    }

    public function test_script_in_admin_text_is_removed(): void
    {
        $product = Product::first();
        $product->update(['description' => '<p>Hello</p><script>alert(1)</script><img src=x onerror=alert(1)>']);

        $this->get($product->url())->assertSee('Hello')->assertDontSee('alert(1)', false);
        $this->assertSame('/', safe_link('javascript:alert(1)'));
        $this->assertSame('/', safe_link('//evil.example'));
        $this->assertSame('/', safe_link('/\\evil.example'));
        $this->assertSame('/products', safe_link('/products'));
    }

    public function test_google_can_read_the_company_and_product_data(): void
    {
        foreach (['/' => 'Organization', Product::first()->url() => 'Product'] as $url => $type) {
            preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $this->get($url)->getContent(), $found);
            $data = json_decode($found[1], true);
            $this->assertSame(['https://schema.org', $type], [$data['@context'] ?? null, $data['@type'] ?? null]);
        }
    }
}
