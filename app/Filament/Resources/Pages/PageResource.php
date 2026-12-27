<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Fields;
use App\Filament\PageBlocks;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $modelLabel = 'page';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make()->columns(2)->schema([
                Fields::titled('title', 'Name'),
                Fields::slug('/')->disabled(fn (?Page $record) => $record?->slug === 'home')
                    ->notIn(['admin', 'products', 'product', 'quote', 'contact', 'blog', 'thank-you', 'media', 'build', 'up'])
                    ->validationMessages(['not_in' => 'The website already uses this address. Choose another one.']),
                Toggle::make('is_published')->label('Show on the website')->default(true)->disabled(fn (?Page $record) => $record?->slug === 'home'),
            ]),
            Section::make('Blocks')->description('Drag to change the order. A block with nothing to show stays hidden on the website.')->schema([
                PageBlocks::builder(),
            ]),
            Fields::seo(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id')
            ->columns([
                TextColumn::make('title')->label('Name')->searchable()->weight('semibold'),
                TextColumn::make('slug')->label('Web address')->formatStateUsing(fn (string $state) => $state === 'home' ? '/' : '/'.$state),
                IconColumn::make('is_published')->label('On website')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()->hidden(fn (Page $record) => $record->slug === 'home')]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
