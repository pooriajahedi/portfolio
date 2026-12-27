<?php

namespace App\Filament\Forms;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;

/** The feature slides and phone shot shown for an own product. */
final class ProjectShowcaseSection
{
    public static function make(): Section
    {
        return Section::make('ویترین محصول')
            ->visible(fn (Get $get): bool => (bool) $get('is_own_product'))
            ->schema([
                Repeater::make('showcase.slides')
                    ->label('اسلایدها')
                    ->schema([
                        TextInput::make('title')->label('عنوان (فارسی)')->required()->maxLength(40),
                        TextInput::make('title_en')->label('عنوان (انگلیسی)')->maxLength(40),
                        TextInput::make('text')->label('توضیح یک‌خطی (فارسی)')->maxLength(160),
                        TextInput::make('text_en')->label('توضیح یک‌خطی (انگلیسی)')->maxLength(160),
                        self::image('image', 'تصویر (فارسی)')->required(),
                        self::image('image_en', 'تصویر (انگلیسی)'),
                    ])
                    ->columns(2)
                    ->reorderable()
                    ->collapsible()
                    ->defaultItems(0)
                    ->columnSpanFull(),
                self::image('showcase.phone', 'تصویر موبایل (فارسی)'),
                self::image('showcase.phone_en', 'تصویر موبایل (انگلیسی)'),
            ])
            ->columns(2)
            ->columnSpanFull();
    }

    private static function image(string $name, string $label): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->disk('public')
            ->directory('projects/showcase')
            ->visibility('public')
            ->openable();
    }
}
