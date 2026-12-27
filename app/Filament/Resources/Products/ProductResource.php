<?php

namespace App\Filament\Resources\Products;

use App\Filament\Fields;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $modelLabel = 'product';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLightBulb;

    protected static string|UnitEnum|null $navigationGroup = 'Catalogue';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make()->columns(2)->schema([
                Fields::titled('name', 'Name'),
                Fields::slug('/product/'),
                Select::make('category_id')->label('Group')->relationship('category', 'name')->required()->searchable()->preload(),
                TextInput::make('price')->label('Price (NPR)')->integer()->minValue(0)->maxValue(100000000)->helperText('Shown only if "Show prices" is on in Site settings.'),
                Textarea::make('summary')->label('Short text')->rows(2)->maxLength(300)->columnSpanFull(),
                Toggle::make('is_published')->label('Show on the website')->default(true),
                Toggle::make('is_featured')->label('Show in "Popular lights"'),
            ]),
            Section::make('Pictures and PDF')->schema([
                Fields::image('images', 'Pictures')->multiple()->reorderable()->appendFiles()->maxFiles(8)->panelLayout('grid')->helperText('The first picture is the main one. Drag to change the order.'),
                FileUpload::make('datasheet')->label('Data sheet (PDF)')->disk('site')->directory('media/uploads')->visibility('public')->acceptedFileTypes(['application/pdf'])->maxSize(20480),
            ]),
            Section::make('Details')->schema([
                Repeater::make('specs')->label('Technical details')->columns(2)->defaultItems(0)->reorderable()->addActionLabel('Add detail')->schema([
                    TextInput::make('label')->label('Name')->placeholder('Power')->required()->maxLength(60),
                    TextInput::make('value')->placeholder('50 W')->required()->maxLength(200),
                ]),
                Repeater::make('features')->label('Good points')->simple(TextInput::make('text')->required()->maxLength(200))->defaultItems(0)->addActionLabel('Add point'),
                Fields::rich('description', 'Description'),
            ]),
            Fields::seo(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')->reorderable('sort')
            ->columns([
                ImageColumn::make('images')->label('')->disk('site')->imageSize(48),
                TextColumn::make('name')->searchable()->weight('semibold')->wrap(),
                TextColumn::make('category.name')->label('Group')->badge()->sortable(),
                ToggleColumn::make('is_featured')->label('Popular'),
                ToggleColumn::make('is_published')->label('On website'),
            ])
            ->filters([SelectFilter::make('category')->label('Group')->relationship('category', 'name')])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
