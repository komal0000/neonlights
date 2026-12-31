<?php

namespace App\Filament\Pages;

use App\Filament\Fields;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class SiteSettings extends SettingsPage
{
    protected static string $group = 'site';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected function fields(): array
    {
        return [
            Section::make('Company')->columns(2)->schema([
                TextInput::make('name')->label('Website name')->required()->maxLength(80),
                TextInput::make('company')->label('Legal company name')->maxLength(120),
                Fields::image('logo', 'Logo'),
                Fields::image('favicon', 'Browser tab icon (favicon)')->helperText('A square picture works best. Empty: the standard icon.'),
                Textarea::make('footer_text')->label('Text at the bottom of each page')->rows(2)->maxLength(200)->columnSpanFull(),
                Toggle::make('show_prices')->label('Show prices')->helperText('Products without a price still say "Ask for a price".'),
            ]),
            Section::make('Contact')->columns(2)->schema([
                Repeater::make('phones')->label('Phone numbers')->simple(TextInput::make('phone')->tel()->required()->maxLength(30))->minItems(1)->maxItems(4)->addActionLabel('Add number'),
                TextInput::make('call_number')->label('"Call now" button number')->tel()->maxLength(30)->placeholder(CALL_NUMBER)->helperText('Empty: '.CALL_NUMBER.'.'),
                TextInput::make('whatsapp')->label('WhatsApp number')->tel()->required()->maxLength(30)->helperText('With country code: +977...'),
                TextInput::make('email')->label('Public email')->email()->required()->maxLength(150),
                TextInput::make('quote_email')->label('Send quotes and messages to')->email()->maxLength(150)->helperText('Empty: no email is sent. They are always in the admin panel.'),
                TextInput::make('meeting_url')->label('Video call room for meetings')->url()->maxLength(500)->helperText('Your own Google Meet or Zoom link. If you fill it in, it goes in the confirmation email of every meeting. Empty: no link is sent, and your team sends one to each visitor.'),
                TextInput::make('hours')->label('Opening hours')->maxLength(100),
                Repeater::make('offices')->columnSpanFull()->columns(2)->defaultItems(0)->collapsed()->addActionLabel('Add office')->itemLabel(fn (array $state) => $state['name'] ?? null)->schema([
                    TextInput::make('name')->required()->maxLength(80),
                    TextInput::make('address')->required()->maxLength(200),
                    TextInput::make('phone')->tel()->maxLength(30),
                    TextInput::make('email')->email()->maxLength(150),
                    TextInput::make('map')->label('Google Maps link')->helperText('Open the place in Google Maps on a computer and copy the long address from the browser. Without it, the map shows the address.')->url()->maxLength(500)->columnSpanFull(),
                ]),
                Repeater::make('socials')->label('Social links')->columnSpanFull()->columns(2)->defaultItems(0)->addActionLabel('Add link')->schema([
                    TextInput::make('label')->label('Name')->required()->maxLength(40),
                    TextInput::make('url')->label('Link')->url()->required()->maxLength(300),
                ]),
            ]),
            Section::make('Google reviews')->columns(2)->description('Copy the numbers from your Google Maps page. Empty: the score does not show.')->schema([
                TextInput::make('google_rating')->label('Score')->numeric()->minValue(1)->maxValue(5),
                TextInput::make('google_count')->label('Number of reviews')->integer()->minValue(1),
                TextInput::make('google_link')->label('Link to the reviews')->url()->maxLength(500)->columnSpanFull(),
            ]),
            Section::make('Google and sharing')->schema([
                TextInput::make('seo_title')->label('Home page title in Google')->maxLength(70),
                Textarea::make('seo_description')->label('Home page text in Google')->rows(2)->maxLength(160),
                Fields::image('share_image', 'Picture for Facebook and WhatsApp'),
                TextInput::make('analytics_id')->label('Google Analytics ID')->placeholder('G-XXXXXXX')->regex('/^G-[A-Z0-9]+$/')->maxLength(20),
            ]),
        ];
    }
}
