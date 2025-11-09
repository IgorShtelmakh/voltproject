<?php

namespace App\Filament\Resources\Manufacturers\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class ManufacturerForm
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
