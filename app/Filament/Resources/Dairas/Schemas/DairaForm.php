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
                    ->label(__('Wilaya')),
                TextInput::make('code')->label(__('Code'))->maxLength(10)->nullable(),
                TextInput::make('name.fr')->label(__('Name (FR)'))->required(),
                TextInput::make('name.ar')->label(__('Name (AR)')),
                TextInput::make('name.en')->label(__('Name (EN)')),
                Toggle::make('is_active')->label(__('Active'))->default(true),
            ]),
        ]);
    }
}
