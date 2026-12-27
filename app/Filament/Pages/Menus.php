<?php

namespace App\Filament\Pages;

use App\Filament\Fields;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

class Menus extends SettingsPage
{
    protected static string $group = 'menu';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3;

    protected function fields(): array
    {
        return [
            Section::make('Top menu')->description('A link to a page that is switched off stays hidden.')->schema([$this->links('header', 7)]),
            Section::make('Bottom menu')->schema([$this->links('footer', 10)]),
        ];
    }

    private function links(string $name, int $max): Repeater
    {
        return Repeater::make($name)->hiddenLabel()->columns(2)->maxItems($max)->reorderable()->addActionLabel('Add link')->schema([
            TextInput::make('label')->label('Text')->required()->maxLength(40),
            Fields::link('url', 'Link')->required(),
        ]);
    }
}
