<?php

namespace App\Filament\Resources\Communes\Schemas;

use App\Models\Daira;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CommuneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                Select::make('daira_id')
                    ->relationship('daira', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Daira $record): string => $record->getLocalizedName())
                    ->required()
                    ->disabled()
                    ->label('Daira'),
                TextInput::make('code')->maxLength(10)->nullable(),
                TextInput::make('name.fr')->label('Name (FR)')->required(),
                TextInput::make('name.ar')->label('Name (AR)'),
                TextInput::make('name.en')->label('Name (EN)'),
                TextInput::make('price')->numeric()->default(0)->required()->suffix(__(' DA')),
                TextInput::make('duration')->numeric()->default(1)->required()->suffix('days'),
                Toggle::make('is_active')->label(__('Active'))->default(true),
            ]),
        ]);
    }
}
