<?php

namespace App\Filament;

use App\Models\Category;
use App\Models\Product;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

/** The blocks staff can put on a page. Each one has a view in resources/views/blocks. */
class PageBlocks
{
    /** Blocks that show a list managed on its own screen; only the heading is edited here. */
    private const LISTS = [
        'categories' => ['Product groups', Heroicon::OutlinedSquares2x2],
        'products' => ['Popular products', Heroicon::OutlinedLightBulb],
        'services' => ['Services', Heroicon::OutlinedWrenchScrewdriver],
        'projects' => ['Finished projects', Heroicon::OutlinedMapPin],
        'testimonials' => ['Customer reviews', Heroicon::OutlinedChatBubbleLeftRight],
        'clients' => ['Client logos', Heroicon::OutlinedBuildingOffice2],
        'faqs' => ['Common questions', Heroicon::OutlinedQuestionMarkCircle],
        'posts' => ['Latest blog posts', Heroicon::OutlinedNewspaper],
    ];

    public static function builder(): Builder
    {
        return Builder::make('blocks')->hiddenLabel()->columnSpanFull()
            ->blocks([
                Block::make('hero')->label('Top banner')->icon(Heroicon::OutlinedPhoto)->maxItems(1)->columns(2)->schema([
                    self::heading()->maxLength(60)->helperText('Short is better: about 30 letters.'),
                    self::text(),
                    TextInput::make('button_label')->label('Button text')->maxLength(40),
                    Fields::link('button_url', 'Button link')->requiredWith('button_label'),
                    TextInput::make('second_label')->label('Second button text')->maxLength(40),
                    Fields::link('second_url', 'Second button link')->requiredWith('second_label'),
                    Fields::image()->required(),
                ]),
                Block::make('facts')->label('Key numbers')->icon(Heroicon::OutlinedHashtag)->schema([
                    Repeater::make('items')->hiddenLabel()->columns(2)->minItems(2)->maxItems(4)->addActionLabel('Add number')->schema([
                        TextInput::make('value')->label('Number')->required()->maxLength(20),
                        TextInput::make('label')->label('Meaning')->required()->maxLength(60),
                    ]),
                ]),
                Block::make('showcase')->label('Product stage')->icon(Heroicon::OutlinedSparkles)->maxItems(1)->schema([
                    self::heading(),
                    Repeater::make('items')->label('Products')->minItems(1)->maxItems(6)->collapsed()->addActionLabel('Add product')
                        ->itemLabel(fn (array $state) => Product::find($state['product_id'] ?? null)?->name)->schema([
                            Select::make('product_id')->label('Product')->options(fn () => Product::orderBy('name')->pluck('name', 'id'))->searchable()->required(),
                            Fields::image('image', 'Cut-out picture')->required()->helperText('PNG or WebP with no background. It stands on a dark stage.'),
                            Repeater::make('points')->label('Short facts')->simple(TextInput::make('point')->required()->maxLength(30))->defaultItems(0)->maxItems(3)->addActionLabel('Add fact'),
                        ]),
                ]),
                Block::make('solar')->label('How solar works (moving picture)')->icon(Heroicon::OutlinedSun)->maxItems(1)->columns(2)->schema([
                    self::heading(),
                    Repeater::make('steps')->label('Day, evening and night')->columnSpanFull()->minItems(3)->maxItems(3)->defaultItems(3)->reorderable(false)->schema([
                        TextInput::make('title')->required()->maxLength(40),
                        Textarea::make('text')->required()->rows(2)->maxLength(200),
                    ]),
                    TextInput::make('button_label')->label('Button text')->maxLength(40),
                    Fields::link('button_url', 'Button link')->requiredWith('button_label'),
                ]),
                Block::make('places')->label('Where will the light go?')->icon(Heroicon::OutlinedLightBulb)->schema([
                    self::heading(), self::text(),
                    Repeater::make('items')->label('Places')->columns(2)->minItems(2)->maxItems(6)->collapsed()->addActionLabel('Add place')
                        ->itemLabel(fn (array $state) => $state['name'] ?? null)->schema([
                            TextInput::make('name')->label('Place')->required()->maxLength(40),
                            Select::make('category_id')->label('Lights to show')->options(fn () => Category::orderBy('sort')->pluck('name', 'id'))->required(),
                            Textarea::make('text')->required()->rows(2)->maxLength(300)->columnSpanFull(),
                            Fields::image()->required(),
                        ]),
                ]),
                Block::make('media')->label('Text with a picture')->icon(Heroicon::OutlinedNewspaper)->columns(2)->schema([
                    self::heading(),
                    Fields::rich('body', 'Text')->required(),
                    Fields::image()->required(),
                    Select::make('side')->label('Picture side')->options(['right' => 'Right', 'left' => 'Left'])->default('right')->required()->columnSpanFull(),
                    TextInput::make('button_label')->label('Button text')->maxLength(40),
                    Fields::link('button_url', 'Button link')->requiredWith('button_label'),
                ]),
                Block::make('proof')->label('Certificates or strong points')->icon(Heroicon::OutlinedShieldCheck)->schema([
                    self::heading(),
                    Repeater::make('items')->hiddenLabel()->minItems(2)->maxItems(6)->addActionLabel('Add point')->schema([
                        TextInput::make('title')->required()->maxLength(60),
                        Textarea::make('text')->required()->rows(2)->maxLength(300),
                        Fields::image('image', 'Logo (can be empty)'),
                        TextInput::make('image_alt')->label('What the logo shows (for blind visitors)')->maxLength(120),
                    ]),
                    Fields::image('image', 'Picture or scan of a certificate (can be empty)'),
                ]),
                Block::make('text')->label('Text')->icon(Heroicon::OutlinedDocumentText)->schema([
                    Fields::rich('body', 'Text')->required(),
                ]),
                Block::make('enquiry')->label('Contact or quote form')->icon(Heroicon::OutlinedEnvelope)->maxItems(1)->schema([
                    self::heading(), self::text(),
                    Select::make('type')->label('Form')->options(['quote' => 'Quote request', 'contact' => 'Message'])->default('quote')->required(),
                ]),
                ...collect(self::LISTS)->map(fn (array $list, string $type) => Block::make($type)->label($list[0])->icon($list[1])->maxItems(1)->schema([
                    self::heading(), self::text(),
                ]))->values(),
            ])
            ->collapsed()->cloneable()->blockNumbers(false)->reorderableWithButtons()->blockPickerColumns(3)->addActionLabel('Add block');
    }

    private static function heading(): TextInput
    {
        return TextInput::make('title')->label('Heading')->required()->maxLength(80)->columnSpanFull();
    }

    private static function text(): Textarea
    {
        return Textarea::make('text')->label('Short text')->rows(2)->maxLength(300)->columnSpanFull();
    }
}
