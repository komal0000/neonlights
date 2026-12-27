<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Filament\Actions\ViewAction;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** The first admin page: what still needs an answer. A row leaves the list when its status changes. */
class NewEnquiries extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return EnquiryResource::table($table)
            ->query(Enquiry::where('status', 'new'))
            ->heading('New quotes and messages')
            ->emptyStateHeading('Nothing new. All quotes and messages have an answer.')
            ->filters([])
            ->recordActions([ViewAction::make()->schema(fn (Schema $schema) => EnquiryResource::infolist($schema))]);
    }
}
