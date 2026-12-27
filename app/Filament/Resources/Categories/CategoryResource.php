<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Fields;
use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $modelLabel = 'product group';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Catalogue';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Fields::titled('name', 'Name'),
            Fields::slug('/products/'),
            Select::make('parent_id')->label('Inside group')->placeholder('None: this is a main group')
                ->relationship('parent', 'name', fn (Builder $query, ?Category $record) => $query->whereNull('parent_id')->when($record, fn ($q) => $q->whereKeyNot($record->id)))
                ->disabled(fn (?Category $record) => (bool) $record?->children()->exists())
                ->helperText('Two levels only. A group that has groups inside it stays a main group.'),
            Textarea::make('summary')->label('Short text')->rows(2)->maxLength(300),
            Fields::image(),
            Fields::seo(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')->reorderable('sort')
            ->columns([
                ImageColumn::make('image')->label('')->disk('site')->imageSize(48),
                TextColumn::make('name')->searchable()->weight('semibold'),
                TextColumn::make('parent.name')->label('Inside group')->placeholder('Main group'),
                TextColumn::make('products_count')->label('Products')->counts('products'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()->hidden(fn (Category $record) => $record->products()->exists() || $record->children()->exists())]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCategories::route('/'),
        ];
    }
}
