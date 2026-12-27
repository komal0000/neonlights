<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use UnitEnum;

/** An admin page that edits one row of the settings table. */
abstract class SettingsPage extends Page
{
    /** The settings key this page edits, e.g. 'site'. */
    protected static string $group;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    public ?array $data = [];

    abstract protected function fields(): array;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function mount(): void
    {
        $this->form->fill(Setting::group(static::$group));
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components($this->fields())->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])->id('form')->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label('Save changes')->submit('save')->keyBindings(['mod+s'])])]),
        ]);
    }

    public function save(): void
    {
        // Merge so keys this form does not show are kept.
        $value = [...Setting::group(static::$group), ...$this->form->getState()];
        Setting::updateOrCreate(['key' => static::$group], ['value' => $value]);

        Notification::make()->success()->title('Saved. The website now shows your changes.')->send();
    }
}
