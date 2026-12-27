<?php

namespace App\Filament;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

/** Form fields used in more than one admin screen. */
class Fields
{
    public static function image(string $name = 'image', string $label = 'Image'): FileUpload
    {
        return FileUpload::make($name)->label($label)->disk('site')->directory('media/uploads')->visibility('public')
            // No SVG: an uploaded SVG can carry script and is served from the site's own address.
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif'])->maxSize(8192)
            // Phone photos are huge; the browser makes them smaller before upload.
            ->automaticallyResizeImagesMode('contain')->automaticallyResizeImagesToWidth('2000')->automaticallyResizeImagesToHeight('2000')->automaticallyUpscaleImagesWhenResizing(false)
            ->columnSpanFull();
    }

    /** The name field; it fills the web address until someone saves the record. */
    public static function titled(string $name, string $label): TextInput
    {
        return TextInput::make($name)->label($label)->required()->maxLength(160)->live(onBlur: true)
            ->afterStateUpdated(fn (Get $get, Set $set, ?string $state, string $operation) => $operation === 'create' && blank($get('slug')) ? $set('slug', Str::slug((string) $state)) : null);
    }

    public static function slug(string $prefix): TextInput
    {
        return TextInput::make('slug')->label('Web address')->prefix($prefix)->required()->alphaDash()->maxLength(160)->unique(ignoreRecord: true);
    }

    public static function link(string $name, string $label): TextInput
    {
        return TextInput::make($name)->label($label)->maxLength(300)->regex('~^(/(?![/\\\\])|#|https?://|tel:|mailto:)~i')
            ->validationMessages(['regex' => 'Start with / for a page on this site, or with https:// for another site.'])
            ->placeholder('/products');
    }

    public static function rich(string $name, string $label): RichEditor
    {
        return RichEditor::make($name)->label($label)->maxLength(100000)->columnSpanFull()
            ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList', 'table'], ['undo', 'redo']]);
    }

    public static function seo(): Section
    {
        return Section::make('Google and sharing')->description('Leave empty to use the normal name and text.')->collapsed()->columnSpanFull()->schema([
            TextInput::make('seo_title')->label('Title in Google')->maxLength(70),
            Textarea::make('seo_description')->label('Text in Google')->rows(2)->maxLength(160),
        ]);
    }
}
