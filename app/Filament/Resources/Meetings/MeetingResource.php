<?php

namespace App\Filament\Resources\Meetings;

use App\Filament\Resources\Meetings\Pages\ManageMeetings;
use App\Models\Meeting;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class MeetingResource extends Resource
{
    protected static ?string $model = Meeting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Inbox';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return Meeting::where('starts_at', '>=', now())->count() ?: null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('starts_at')->label('When (Nepal time)')->dateTime('l, d M Y g:i A'),
            TextEntry::make('meeting_url')->label('Video call')->placeholder('No link. Send one to the visitor.')->url(fn (Meeting $record) => $record->meeting_url, shouldOpenInNewTab: true),
            TextEntry::make('name'),
            TextEntry::make('phone')->copyable(),
            TextEntry::make('email')->copyable(),
            TextEntry::make('message')->placeholder('-')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at')
            ->columns([
                TextColumn::make('starts_at')->label('When')->dateTime('D d M Y g:i A')->sortable(),
                TextColumn::make('name')->searchable()->weight('semibold'),
                TextColumn::make('phone')->searchable()->copyable(),
                TextColumn::make('email')->searchable(),
            ])
            ->filters([
                Filter::make('coming')->label('Only coming meetings')->default()->query(fn (Builder $query) => $query->where('starts_at', '>=', now()->subMinutes(Meeting::MINUTES))),
            ])
            ->recordActions([ViewAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageMeetings::route('/')];
    }
}
