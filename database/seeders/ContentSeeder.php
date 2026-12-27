<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Redirect;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * The content of the old WordPress site. It runs once: after that the admin panel owns the content,
 * so a second run must not bring back what staff renamed or deleted.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        File::copyDirectory(database_path('content/media'), public_path('media'));

        if (Setting::whereKey('site')->exists()) {
            return;
        }

        DB::transaction(function (): void {
            $this->settings();
            $this->categories();
            $this->products();
            $this->pages();
            $this->lists();
            $this->reviews();
            $this->redirects();
        });
    }

    private function settings(): void
    {
        Setting::firstOrCreate(['key' => 'site'], ['value' => [
            'name' => 'NeoNew Lights',
            'company' => 'Om Bijay Engineering Pvt. Ltd.',
            'logo' => 'media/site/logo.webp',
            'phones' => ['+977 9851211714', '+977 9802025849'],
            'whatsapp' => '+977 9851211714',
            'email' => 'inquiry@neonlightsnepal.com',
            'quote_email' => null, // empty until the client confirms who receives quotes
            'hours' => 'Sunday to Friday, 9 AM to 5 PM',
            'offices' => [
                ['name' => 'Head office, Biratnagar', 'address' => 'Biratnagar, Koshi, Nepal', 'phone' => '+977 9802025849', 'email' => 'inquiry@neonlightsnepal.com', 'map' => 'https://www.google.com/maps/search/?api=1&query=26.4426422,87.2864173'],
                ['name' => 'Showroom, Kathmandu', 'address' => 'Banasthali, Kathmandu, Nepal', 'phone' => '+977 9705625853', 'email' => 'ktmshowroom@neonlightsnepal.com', 'map' => 'https://www.google.com/maps/search/?api=1&query=27.7239578,85.298115'],
            ],
            'socials' => [
                ['label' => 'Facebook', 'url' => 'https://www.facebook.com/neonlightsnepal'],
                ['label' => 'YouTube', 'url' => 'https://www.youtube.com/@neonlights3404'],
                ['label' => 'Daraz', 'url' => 'https://www.daraz.com.np/shop/neon-light/'],
            ],
            'google_rating' => 4.9,
            'google_count' => 15,
            'google_link' => 'https://search.google.com/local/reviews?placeid=ChIJ6zsJ57h17zkRZrorPKnv3As',
            'show_prices' => false,
            'footer_text' => 'Street, solar, flood and tower lights for all of Nepal.',
            'seo_title' => 'NeoNew Lights: LED street, solar and flood lights in Nepal',
            'seo_description' => 'LED street lights, solar street lights, flood lights and tower lights in Nepal. ISO 9001:2015 certified and tested by RETS. Ask for a price today.',
            'share_image' => 'media/site/road-at-night.webp',
            'analytics_id' => null,
        ]]);

        Setting::firstOrCreate(['key' => 'menu'], ['value' => [
            'header' => [
                ['label' => 'Products', 'url' => '/products'],
                ['label' => 'About', 'url' => '/about'],
                ['label' => 'Services', 'url' => '/services'],
                ['label' => 'Projects', 'url' => '/projects'],
                ['label' => 'Blog', 'url' => '/blog'],
                ['label' => 'Contact', 'url' => '/contact'],
            ],
            'footer' => [
                ['label' => 'About us', 'url' => '/about'],
                ['label' => 'Warranty', 'url' => '/warranty-policy'],
                ['label' => 'Privacy', 'url' => '/privacy-policy'],
                ['label' => 'Contact', 'url' => '/contact'],
            ],
        ]]);
    }

    private function categories(): void
    {
        $tree = [
            ['street-lights', 'Street Lights', 'For roads, lanes and highways on grid power.', 'media/products/street-light-50w.webp', [
                ['ac-street-lights', 'AC Street Lights', 'They use little power and give bright light on roads, paths and yards. Built for the weather in Nepal: heat, heavy rain and dust.'], ['highway-lights', 'Highway Lights'],
            ]],
            ['solar-street-lights', 'Solar Street Lights', 'For places without a power line, or without a power bill.', 'media/products/2in1-solar-street-light-200w.webp', [
                ['all-in-one-solar', 'All In One Solar'], ['2-in-1-solar', '2 In 1 Solar'],
            ]],
            ['flood-lights', 'Flood Lights', 'For grounds, buildings, stages and gardens.', 'media/products/flood-light-3.webp', [
                ['glass-model-flood-lights', 'Glass Model'], ['lens-model-flood-lights', 'Lens Model'], ['back-choke-flood-lights', 'Back Choke'], ['rgb-flood-lights', 'RGB'], ['stage-lights', 'Stage Lights'],
            ]],
            ['tower-lights', 'Tower Lights', 'For masts and large open areas, 150 W to 400 W.', 'media/products/tower-light-4.webp', []],
            ['indoor-lights', 'Indoor Lights', 'Bulbs, tubes and panels for homes and offices.', 'media/products/led-surface-panel-light.webp', [
                ['panel-lights', 'Panel Lights'], ['bulbs-and-tubes', 'Bulbs and Tubes'],
            ]],
            ['accessories', 'Accessories', 'Day and night sensors, and pole angles.', 'media/products/on-off-photocell-sensor-day-night-10a.webp', []],
        ];

        $sort = 0;
        foreach ($tree as [$slug, $name, $summary, $image, $children]) {
            $parent = Category::firstOrCreate(['slug' => $slug], ['name' => $name, 'summary' => $summary, 'image' => $image, 'sort' => $sort += 10]);
            foreach ($children as $child) {
                Category::firstOrCreate(['slug' => $child[0]], ['name' => $child[1], 'summary' => $child[2] ?? null, 'parent_id' => $parent->id, 'sort' => ++$sort]);
            }
        }
    }

    private function products(): void
    {
        $categories = Category::pluck('id', 'slug');
        $featured = ['street-light-50w', 'street-light', '2in1-solar-street-light-200w', 'all-in-one-solar-street-light', 'lens-model-flood-light', 'flood-light-3', 'tower-light-4', 'highway-light'];

        foreach (File::json(database_path('content/products.json')) as $item) {
            preg_match('/(\d+)W$/', $item['name'], $watts);
            Product::firstOrCreate(['slug' => $item['slug']], [
                'category_id' => $categories[$item['category']],
                'name' => $item['name'],
                'description' => collect($item['description'])->map(fn ($p) => '<p>'.e($p).'</p>')->implode('') ?: null,
                'features' => $item['features'],
                'specs' => $item['specs'],
                'images' => array_values(array_filter($item['images'])),
                'price' => $item['price'],
                'is_featured' => in_array($item['slug'], $featured, true),
                'sort' => (int) ($watts[1] ?? 0), // low power first
            ]);
        }
    }

    private function pages(): void
    {
        $texts = File::json(database_path('content/texts.json'));
        $category = fn (string $slug) => Category::where('slug', $slug)->value('id');
        $product = fn (string $slug) => Product::where('slug', $slug)->value('id');
        $block = fn (string $type, array $data) => ['type' => $type, 'data' => $data];

        $certificates = $block('proof', ['title' => 'We claim, we prove', 'image' => null, 'items' => [
            ['title' => 'ISO 9001:2015', 'image' => 'media/certificates/iso-9001-2015.webp', 'image_alt' => 'ISO 9001:2015 logo', 'text' => 'We are a certified company, and we assemble every product to the ISO guidelines.'],
            ['title' => 'Tested by RETS', 'image' => 'media/certificates/nast-seal.webp', 'image_alt' => 'Seal of the Nepal Academy of Science and Technology', 'text' => 'The Renewable Energy Test Station in Nepal tests our products. The results match what we claim.'],
            ['title' => 'RoHS', 'image' => 'media/certificates/rohs.webp', 'image_alt' => 'RoHS compliant logo', 'text' => 'Our products are free from hazardous materials, so they are clean to make and to recycle.'],
        ]]);

        Page::firstOrCreate(['slug' => 'home'], ['title' => 'Home', 'blocks' => [
            $block('hero', [
                'title' => 'LED lights for Nepal’s roads',
                'text' => 'Street, solar, flood and tower lights for municipalities, contractors and homes. Delivered all over Nepal with a 2 year warranty.',
                'button_label' => 'Get a quote', 'button_url' => '/quote',
                'second_label' => 'See all lights', 'second_url' => '/products',
                'image' => 'media/site/road-at-night.webp',
            ]),
            $block('facts', ['items' => [
                ['value' => 'IP66', 'label' => 'Waterproof street lights'],
                ['value' => '2 years', 'label' => 'Warranty on NeoNew products'],
                ['value' => '500 a day', 'label' => 'Lights our plant can assemble'],
                ['value' => '10,000+', 'label' => 'Lights installed for municipalities'],
            ]]),
            $block('showcase', ['title' => 'Meet the lights', 'items' => [
                ['product_id' => $product('street-light-50w'), 'image' => 'media/showcase/street-light.webp', 'points' => ['IP66 waterproof', '85 V to 275 V input', '140 lumens per watt']],
                ['product_id' => $product('all-in-one-solar-street-light'), 'image' => 'media/showcase/solar-light.webp', 'points' => ['32 W solar panel', 'Full in 4 to 6 hours', '12 hours of light']],
                ['product_id' => $product('highway-light'), 'image' => 'media/showcase/highway-light.webp', 'points' => ['IP66 waterproof', '100 V to 305 V input', 'Aluminium body']],
                ['product_id' => $product('tower-light-4'), 'image' => 'media/showcase/tower-light.webp', 'points' => ['For masts and towers', 'Adjustable bracket', 'Weather resistant']],
            ]]),
            $certificates,
            $block('categories', ['title' => 'Find your light', 'text' => null]),
            $block('solar', ['title' => 'One day with a solar light', 'steps' => [
                ['title' => 'Day', 'text' => 'The panel fills the battery in 4 to 6 hours of sun.'],
                ['title' => 'Evening', 'text' => 'The sun goes down and the light takes over. No cable, no power bill.'],
                ['title' => 'Night', 'text' => 'A full battery gives about 12 hours of light.'],
            ], 'button_label' => 'See solar lights', 'button_url' => '/products/solar-street-lights']),
            $block('places', ['title' => 'Where will the light go?', 'text' => 'Pick a place. We show the lights that fit it.', 'items' => [
                ['name' => 'Road or lane', 'text' => 'Lens model street lights spread the light along the road. Sizes from 24 W to 100 W.', 'image' => 'media/site/avenue.webp', 'category_id' => $category('ac-street-lights')],
                ['name' => 'No power line', 'text' => 'Solar lights charge by day and work by night. No cable and no electricity bill.', 'image' => 'media/site/double-arm-pole.webp', 'category_id' => $category('solar-street-lights')],
                ['name' => 'School or playground', 'text' => 'Flood lights cover a wide ground with even light, so play can go on after dark.', 'image' => 'media/site/school-ground.webp', 'category_id' => $category('flood-lights')],
                ['name' => 'Tower or bus park', 'text' => 'Tower lights from 150 W to 400 W light a large open area from one mast.', 'image' => 'media/site/tower-mast.webp', 'category_id' => $category('tower-lights')],
                ['name' => 'Warehouse', 'text' => 'Round 50 W to 150 W lights with an IP66 aluminium body for high roofs.', 'image' => 'media/site/warehouse.webp', 'category_id' => $category('highway-lights')],
            ]]),
            $block('projects', ['title' => 'Finished projects', 'text' => null]),
            $block('testimonials', ['title' => 'What customers say', 'text' => null]),
            $block('clients', ['title' => 'Who we work with', 'text' => null]),
            $block('faqs', ['title' => 'Common questions', 'text' => null]),
            $block('enquiry', ['title' => 'Tell us what you need', 'text' => 'Send the place, the number of lights and a phone number. We call you back with a price.', 'type' => 'quote']),
        ]]);

        Page::firstOrCreate(['slug' => 'about'], ['title' => 'About us', 'blocks' => [
            $block('hero', ['title' => 'Lighting Nepal since 2075 B.S.', 'text' => 'NeoNew Lights is a brand of Om Bijay Engineering Pvt. Ltd. in Biratnagar, with a showroom in Kathmandu.', 'image' => 'media/site/road-at-dusk.webp']),
            $block('facts', ['items' => [
                ['value' => '100,000+', 'label' => 'Lights sold'],
                ['value' => '450+', 'label' => 'Happy customers'],
                ['value' => '14+', 'label' => 'Product categories'],
            ]]),
            $block('media', ['title' => 'Our journey', 'body' => '<p>Our journey started with a simple wish: to brighten the streets and spaces of Nepal with reliable and affordable lighting.</p><p>We saw the need for outdoor lights that can endure the varied climates of our country. Since then we have grown from a small startup into a lighting manufacturer for urban and rural areas.</p><p>We sell premium quality at a reasonable price. We design our lights for the conditions in Nepal, to save power and to last long.</p>', 'image' => 'media/site/flood-light-range.webp', 'side' => 'right']),
            $block('proof', ['title' => 'What we work for', 'image' => null, 'items' => [
                ['title' => 'Our mission', 'text' => 'To make indoor and outdoor places safer, more useful and more pleasant with modern lighting. We want to give you better products and better service than you expect, and to care for the environment.'],
                ['title' => 'Our vision', 'text' => 'To be known as a leading manufacturer and supplier of indoor and outdoor lights in Nepal, and to give our customers superior value every time.'],
                ['title' => 'Our promise', 'text' => 'Fair prices, so every community can have good lights, whatever its size or budget.'],
            ]]),
            $certificates,
            $block('media', ['title' => 'Light that respects nature', 'body' => '<p>We care for the environment in everything we do: product design, manufacturing, packaging and distribution.</p><p>When you choose NeoNew, you get a very good light. You also help to make a brighter, greener future for the next generations.</p>', 'image' => 'media/site/solar-street-light.webp', 'side' => 'left', 'button_label' => 'See solar lights', 'button_url' => '/products/solar-street-lights']),
            $block('enquiry', ['title' => 'Talk to our team', 'text' => 'Tell us about your project. We help you choose the right light.', 'type' => 'contact']),
        ]]);

        Page::firstOrCreate(['slug' => 'services'], ['title' => 'Services', 'blocks' => [
            $block('hero', ['title' => 'Installation and repair', 'text' => 'We install and repair AC and solar street lights in the major cities of Nepal.', 'button_label' => 'Ask for a visit', 'button_url' => '/quote', 'image' => 'media/site/tower-mast-2.webp']),
            $block('services', ['title' => 'What we do', 'text' => null]),
            $block('enquiry', ['title' => 'Ask for a service', 'text' => 'Tell us the place and what is wrong, or what you want to install.', 'type' => 'contact']),
        ]]);

        Page::firstOrCreate(['slug' => 'projects'], ['title' => 'Projects', 'is_published' => false, 'blocks' => [
            $block('projects', ['title' => 'Finished projects', 'text' => null]),
            $block('enquiry', ['title' => 'Plan your project with us', 'text' => null, 'type' => 'quote']),
        ]]);

        foreach (['warranty-policy' => 'Warranty policy', 'privacy-policy' => 'Privacy policy'] as $slug => $title) {
            Page::firstOrCreate(['slug' => $slug], ['title' => $title, 'blocks' => [
                $block('text', ['body' => $texts[$slug]['body']]),
                ...($slug === 'warranty-policy' ? [$block('enquiry', ['title' => 'Make a warranty claim', 'text' => 'Tell us the product, the date on your bill and what is wrong. Our support team calls you back.', 'type' => 'contact'])] : []),
            ]]);
        }

        $slug = 'best-lights-for-school-playground-and-compound';
        Post::firstOrCreate(['slug' => $slug], [
            'title' => $texts[$slug]['title'],
            'excerpt' => 'How to choose lights that make a school playground safe and useful after dark.',
            'body' => $texts[$slug]['body'],
            'image' => 'media/site/school-ground.webp',
            'published_at' => $texts[$slug]['date'],
        ]);
    }

    private function lists(): void
    {
        $faqs = [
            ['How do I order a light?', 'Open the product and choose "Get a quote", or send us a WhatsApp message. Our team tells you the price and the delivery time.'],
            ['Do you install the lights?', 'Yes. We install and repair street lights in the major cities of Nepal. Ask our team about your area.'],
            ['Do the lights save electricity?', 'Yes. Low energy use is one of our main goals when we design a product, without losing brightness.'],
            ['What if a light fails under warranty?', 'Contact our support team and keep your bill. If it is a manufacturing defect, we repair or replace the light.'],
            ['Can you make a custom lighting plan?', 'Yes. Tell us about the place and the need, and our team plans a solution with you.'],
            ['Which street lights do you have?', 'LED street lights for grid power, solar street lights and highway lights. There are sizes for villages, cities and businesses.'],
            ['How strong are the street lights?', 'They are built for hard weather: very hot or cold days, heavy rain and dust. We use good materials, so they work for a long time.'],
        ];
        foreach ($faqs as $i => [$question, $answer]) {
            Faq::firstOrCreate(['question' => $question], ['answer' => $answer, 'sort' => $i]);
        }

        $services = [
            ['Installation', 'We fix the pole, the arm and the light, connect the power and test it at night. For AC and solar street lights.'],
            ['Repair', 'We find the fault and repair or replace the driver, the LED plate, the battery or the sensor.'],
            ['Custom lighting', 'Tell us the place and the budget. We suggest the power, the height and the number of lights.'],
        ];
        foreach ($services as $i => [$title, $body]) {
            Service::firstOrCreate(['title' => $title], ['body' => $body, 'sort' => $i]);
        }
    }

    /** The Google reviews the old site showed, without the one the company's own account wrote. */
    private function reviews(): void
    {
        $reviews = [
            ['Bijay Yadav', 'The best places for all your indoor and outdoor lighting solutions in Nepal. Have been a happy customer so far. The genuine products and best rate.'],
            ['Bijay Yadav', 'Best quality high brightness'],
            ['Vijay Yadav', null], ['Bada Business', null], ['Saloni Electric', null], ['Abhishek Yadav', null],
            ['Avishek Adhikari', null], ['Avilash Adhikari', null], ['Priti Yadav', null],
        ];
        foreach ($reviews as $i => [$name, $quote]) {
            Testimonial::firstOrCreate(['name' => $name, 'quote' => $quote], ['company' => 'Google review, December 2023', 'rating' => 5, 'sort' => $i]);
        }
    }

    /** Old WordPress addresses. Product pages kept their address, so they need none. */
    private function redirects(): void
    {
        $map = [
            'street-lights-in-nepal' => '/products', 'shop' => '/products', 'cart' => '/products', 'checkout' => '/products', 'my-account' => '/products',
            'neon-light-nepal' => '/contact', 'get-quotation' => '/quote', 'who-we-are' => '/about', 'who-we-do' => '/services',
            'street-light' => '/products/ac-street-lights', 'highway-lights-in-nepal' => '/products/highway-lights',
            'all-in-one-solar-street-light' => '/products/all-in-one-solar', 'solar-street-light-2' => '/products/2-in-1-solar',
            'flood-light' => '/products/glass-model-flood-lights', 'glass-model-flood-light' => '/products/glass-model-flood-lights',
            'lens-model-flood-light' => '/products/lens-model-flood-lights', 'rgb-light' => '/products/rgb-flood-lights', 'rgb-flood-light' => '/products/rgb-flood-lights',
            'back-choke-flood-light' => '/products/back-choke-flood-lights', 'flood-light-tower-light' => '/products/tower-lights', 'panel-lights' => '/products/panel-lights',
            'category/school-lighting-solutions' => '/blog', 'category/uncategorized' => '/blog', 'hello-world' => '/blog', 'author/admin' => '/blog',
            'product-tag/ac-street-light' => '/products/ac-street-lights', 'product-tag/charging-bulb' => '/products/bulbs-and-tubes', 'product-tag/council-panel-light' => '/products/panel-lights', 'product-tag/flood-light' => '/products/flood-lights',
            'best-lights-for-school-playground-and-compound' => '/blog/best-lights-for-school-playground-and-compound',
            'product/ac-street-light-new-model-50w' => '/product/street-light-50w',
            'product-category/2in1-flood-light' => '/products/glass-model-flood-lights', 'product-category/2in1-solar-street-light' => '/products/2-in-1-solar',
            'product-category/ac-street-lights' => '/products/ac-street-lights', 'product-category/street-lights-in-nepal' => '/products/street-lights',
            'product-category/all-in-one-solar-street-light' => '/products/all-in-one-solar', 'product-category/angle' => '/products/accessories', 'product-category/photocell' => '/products/accessories',
            'product-category/back-choke-flood-lights' => '/products/back-choke-flood-lights', 'product-category/big-dipper-light' => '/products/stage-lights',
            'product-category/charging-bulb' => '/products/bulbs-and-tubes', 'product-category/led-bulb' => '/products/bulbs-and-tubes', 'product-category/tube-light' => '/products/bulbs-and-tubes',
            'product-category/council-panel-light' => '/products/panel-lights', 'product-category/led-surface-panel-light' => '/products/panel-lights', 'product-category/rgb-council-light' => '/products/panel-lights', 'product-category/rgb-surface-light' => '/products/panel-lights',
            'product-category/flood-lights' => '/products/flood-lights', 'product-category/lens-model-flood-light' => '/products/lens-model-flood-lights', 'product-category/rgb-flood-light' => '/products/rgb-flood-lights',
            'product-category/highway-lights' => '/products/highway-lights', 'product-category/indoor-lights-2' => '/products/indoor-lights', 'product-category/outdoor-lights' => '/products',
            'product-category/tower-light' => '/products/tower-lights', 'product-category/tower-lights' => '/products/tower-lights',
        ];
        foreach ($map as $from => $to) {
            Redirect::firstOrCreate(['from' => $from], ['to' => $to]);
        }
    }
}
