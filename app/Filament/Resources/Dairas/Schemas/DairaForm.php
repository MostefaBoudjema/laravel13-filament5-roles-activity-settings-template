<?php

namespace App\Filament\Resources\Dairas\Schemas;

use App\Models\Wilaya;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DairaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                Select::make('wilaya_id')
                    ->relationship('wilaya', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Wilaya $record): string => $record->getLocalizedName())
                    ->required()
                    ->disabled()
                    ->label('Wilaya'),
                TextInput::make('code')->maxLength(10)->nullable(),
                TextInput::make('name.fr')->label('Name (FR)')->required(),
                TextInput::make('name.ar')->label('Name (AR)'),
                TextInput::make('name.en')->label('Name (EN)'),
                Toggle::make('is_active')->label(__('Active'))->default(true),
            ]),
        ]);
    }
}
