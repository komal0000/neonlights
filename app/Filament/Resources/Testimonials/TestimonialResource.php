<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\Fields;
use App\Filament\Resources\Testimonials\Pages\ManageTestimonials;
use App\Models\Testimonial;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $modelLabel = 'customer review';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('name')->required()->maxLength(100),
            TextInput::make('company')->label('Company or place')->maxLength(120),
            TextInput::make('rating')->label('Stars (1 to 5)')->integer()->minValue(1)->maxValue(5)->requiredWithout('quote'),
            Textarea::make('quote')->label('What they said')->requiredWithout('rating')->rows(4)->maxLength(600)->helperText('Use only real words from a real customer. Empty: only the name and the stars show.'),
            Fields::image('image', 'Photo'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')->reorderable('sort')
            ->columns([
                TextColumn::make('name')->searchable()->weight('semibold'),
                TextColumn::make('company')->label('Company or place')->placeholder('-'),
                TextColumn::make('rating')->label('Stars')->placeholder('-'),
                TextColumn::make('quote')->label('What they said')->limit(60),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTestimonials::route('/'),
        ];
    }
}
