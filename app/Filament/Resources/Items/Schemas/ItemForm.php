<?php

namespace App\Filament\Resources\Items\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class ItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->relationship('product', 'title')
                    ->required()
                    ->searchable()
                    ->preload(),
                Select::make('distributor_id')
                    ->relationship('distributor', 'title')
                    ->required()
                    ->searchable()
                    ->preload(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->maxValue(999999.99),
                TextInput::make('availability')
                    ->required()
                    ->numeric()
                    ->label('Stock')
                    ->minValue(0),
                TextInput::make('url')
                    ->required()
                    ->url()
                    ->maxLength(255),
            ]);
    }
}
