<?php

namespace App\Filament\Resources\Enquiries;

use App\Filament\Resources\Enquiries\Pages\ManageEnquiries;
use App\Models\Enquiry;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class EnquiryResource extends Resource
{
    protected static ?string $model = Enquiry::class;

    protected static ?string $modelLabel = 'enquiry';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Inbox';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return Enquiry::where('status', 'new')->count() ?: null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('name'),
            TextEntry::make('phone')->copyable(),
            TextEntry::make('email')->placeholder('-')->copyable(),
            TextEntry::make('created_at')->label('Received')->dateTime('d M Y H:i'),
            TextEntry::make('product_name')->label('Product')->placeholder('-'),
            TextEntry::make('quantity')->placeholder('-'),
            TextEntry::make('message')->placeholder('-')->columnSpanFull(),
        ]);
    }

    public static function csv(): StreamedResponse
    {
        // A cell that starts with one of these is run as a formula by Excel, and visitors write these cells.
        $safe = fn ($value) => preg_match('/^[=+\-@\t\r]/', (string) $value) ? "'".$value : (string) $value;

        return response()->streamDownload(function () use ($safe) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // so Excel reads Nepali letters
            fputcsv($file, ['Received', 'Type', 'Status', 'Name', 'Phone', 'Email', 'Product', 'Quantity', 'Message'], escape: '');
            foreach (Enquiry::latest()->lazy() as $e) {
                fputcsv($file, array_map($safe, [$e->created_at->format('Y-m-d H:i'), $e->type, $e->status, $e->name, $e->phone, $e->email, $e->product_name, $e->quantity, $e->message]), escape: '');
            }
            fclose($file);
        }, 'enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Select::make('status')->options(Enquiry::STATUSES)->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Received')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('type')->badge()->formatStateUsing(fn (string $state) => $state === 'quote' ? 'Quote' : 'Message'),
                TextColumn::make('name')->searchable()->weight('semibold'),
                TextColumn::make('phone')->searchable()->copyable(),
                TextColumn::make('product_name')->label('Product')->placeholder('-')->wrap(),
                TextColumn::make('quantity')->placeholder('-'),
                SelectColumn::make('status')->options(Enquiry::STATUSES)->selectablePlaceholder(false),
            ])
            ->filters([
                SelectFilter::make('status')->options(Enquiry::STATUSES),
                SelectFilter::make('type')->options(['quote' => 'Quote', 'contact' => 'Message']),
            ])
            ->recordActions([ViewAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageEnquiries::route('/'),
        ];
    }
}
