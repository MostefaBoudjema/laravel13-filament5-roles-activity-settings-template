<?php

namespace App\Filament\Resources\Communes\Schemas;

use App\Models\Daira;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Section;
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
                    ->label(__('Daira')),
                TextInput::make('code')->label(__('Code'))->maxLength(10)->nullable(),
                TextInput::make('name.fr')->label(__('Name (FR)'))->required(),
                TextInput::make('name.ar')->label(__('Name (AR)')),
                TextInput::make('name.en')->label(__('Name (EN)')),
                ViewField::make('location_map')
                    ->label(__('Localisation sur la carte'))
                    ->view('filament.forms.components.google-map-picker')
                    ->viewData(['latField' => 'latitude', 'lngField' => 'longitude'])
                    ->dehydrated(false)
                    ->columnSpanFull(),
                TextInput::make('latitude')
                    ->label(__('Latitude'))
                    ->numeric()
                    ->nullable()
                    ->live(onBlur: true),
                TextInput::make('longitude')
                    ->label(__('Longitude'))
                    ->numeric()
                    ->nullable()
                    ->live(onBlur: true),
                TextInput::make('price')->label(__('Price'))->numeric()->default(0)->required()->suffix(__(' DA')),
                TextInput::make('duration')->label(__('Duration'))->numeric()->default(1)->required()->suffix(__(' days')),
                Toggle::make('is_active')->label(__('Active'))->default(true),
            ]),
        ]);
    }
}
