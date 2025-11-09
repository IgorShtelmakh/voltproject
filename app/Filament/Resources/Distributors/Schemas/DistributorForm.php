<?php

namespace App\Filament\Resources\Distributors\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class DistributorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('picture_url')
                    ->label('Picture URL')
                    ->url()
                    ->maxLength(255),
            ]);
    }
}
