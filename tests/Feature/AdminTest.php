<?php

namespace Tests\Feature;

use App\Filament\Pages\Menus;
use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Widgets\NewEnquiries;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Process\Exceptions\ProcessFailedException;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;
use ZipArchive;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = ContentSeeder::class;

    private User $admin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create()->refresh();
        $this->editor = User::factory()->create()->refresh();
    }

    public function test_only_the_first_account_becomes_admin(): void
    {
        $this->assertTrue($this->admin->isAdmin());
        $this->assertFalse($this->editor->isAdmin());
    }

    public function test_visitors_cannot_open_the_admin_panel(): void
    {
        $this->get('/admin/products')->assertRedirect('/admin/login');
    }

    public function test_every_admin_screen_opens(): void
    {
        $this->actingAs($this->admin);
        $this->assertFileExists(public_path('css/filament/filament/app.css'), 'Run: php artisan filament:upgrade');
        foreach (['', '/enquiries', '/meetings', '/products', '/products/create', '/categories', '/pages', '/pages/create', '/posts', '/posts/create', '/services', '/projects', '/faqs', '/testimonials', '/clients', '/site-settings', '/menus', '/redirects', '/users', '/profile'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
    }

    public function test_an_editor_cannot_open_settings_or_accounts(): void
    {
        $this->actingAs($this->editor);
        $this->get('/admin/products')->assertOk();
        foreach (['/site-settings', '/menus', '/redirects', '/users'] as $path) {
            $this->get('/admin'.$path)->assertForbidden();
        }
    }

    public function test_staff_can_add_and_change_a_product(): void
    {
        $this->actingAs($this->editor);
        Livewire::test(CreateProduct::class)
            ->fillForm(['name' => 'New Light 60W', 'slug' => 'new-light-60w', 'category_id' => Category::first()->id])
            ->call('create')->assertHasNoFormErrors();
        $this->get('/product/new-light-60w')->assertOk()->assertSee('New Light 60W');

        $product = Product::firstWhere('slug', 'street-light-50w');
        Livewire::test(EditProduct::class, ['record' => $product->id])
            ->fillForm(['name' => 'Better Light'])->call('save')->assertHasNoFormErrors();

        // Saving one field must not lose the imported details or pictures.
        $after = $product->fresh();
        $this->assertSame('Better Light', $after->name);
        $this->assertSame($product->images, $after->images);
        $this->assertEquals($product->specs, $after->specs);
        $this->assertSame($product->features, $after->features);
    }

    public function test_saving_the_home_page_keeps_its_blocks(): void
    {
        $this->actingAs($this->editor);
        $home = Page::firstWhere('slug', 'home');
        Livewire::test(EditPage::class, ['record' => $home->id])->call('save')->assertHasNoFormErrors();

        $this->assertSame(array_column($home->blocks, 'type'), array_column($home->fresh()->blocks, 'type'));
        foreach (['showcase', 'solar', 'places'] as $type) {
            $data = fn (Page $page) => collect($page->blocks)->firstWhere('type', $type)['data'];
            $this->assertEquals($data($home), $data($home->fresh()));
        }
        $this->assertSame('home', $home->fresh()->slug);
        $this->get('/')->assertOk()->assertSee('media/site/road-at-night.webp', false)->assertSee('Where will the light go?');
    }

    public function test_settings_and_menus_change_the_website(): void
    {
        $this->actingAs($this->admin);
        Livewire::test(SiteSettings::class)->fillForm(['hours' => 'Every day, 8 to 8'])->call('save')->assertHasNoFormErrors();
        Livewire::test(Menus::class)->call('save')->assertHasNoFormErrors();

        $this->assertSame('media/site/logo.webp', Setting::group('site')['logo']);
        $this->assertCount(2, Setting::group('site')['phones']);
        $this->get('/')->assertSee('Every day, 8 to 8')->assertSee('+977 9851211714');
    }

    public function test_a_group_with_products_cannot_be_deleted(): void
    {
        $this->actingAs($this->admin);
        Livewire::test(ManageCategories::class)->assertTableActionHidden('delete', Category::firstWhere('slug', 'tower-lights'));
    }

    public function test_the_excel_file_cannot_run_formulas(): void
    {
        Enquiry::create(['type' => 'quote', 'name' => '=cmd()', 'phone' => '9800000000']);

        ob_start();
        EnquiryResource::csv()->sendContent();
        $this->assertStringContainsString("'=cmd()", ob_get_clean());
    }

    public function test_the_first_page_shows_only_new_enquiries(): void
    {
        $this->actingAs($this->editor);
        $new = Enquiry::create(['type' => 'quote', 'name' => 'Sita', 'phone' => '9800000000', 'message' => 'Ten lights'])->refresh();
        $closed = Enquiry::create(['type' => 'contact', 'name' => 'Ram', 'phone' => '9800000001', 'status' => 'closed']);

        $this->get('/admin')->assertOk()->assertSeeLivewire(NewEnquiries::class);
        Livewire::test(NewEnquiries::class)->assertCanSeeTableRecords([$new])->assertCanNotSeeTableRecords([$closed])
            ->mountTableAction('view', $new)->assertMountedActionModalSee('Ten lights');
    }

    public function test_the_backup_holds_the_database_and_pictures_and_old_ones_go(): void
    {
        $disk = Storage::fake('local');
        foreach (range(1, 8) as $day) {
            $disk->put("backups/site-2020-01-0$day-020000.zip", 'old');
        }

        $this->artisan('site:backup')->assertSuccessful();

        $files = $disk->files('backups');
        $this->assertCount(7, $files);
        $this->assertNotContains('backups/site-2020-01-02-020000.zip', $files);
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($disk->path(collect($files)->sort()->last())));
        $this->assertStringContainsString('CREATE TABLE `products`', $zip->getFromName('database.sql'));
        $this->assertNotFalse($zip->locateName('media/site/logo.webp'));
        $zip->close();
    }

    public function test_a_failed_backup_keeps_the_old_ones(): void
    {
        $disk = Storage::fake('local');
        $disk->put('backups/site-2020-01-01-020000.zip', 'old');
        Process::fake(['*' => Process::result(exitCode: 1)]);

        try {
            $this->artisan('site:backup')->run();
            $this->fail('The backup must report the problem.');
        } catch (ProcessFailedException) {
            $this->assertSame(['backups/site-2020-01-01-020000.zip'], $disk->files('backups'));
        }
    }
}
