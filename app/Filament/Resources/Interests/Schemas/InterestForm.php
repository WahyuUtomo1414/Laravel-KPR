<?php

namespace App\Filament\Resources\Interests\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InterestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('house_id')
                    ->required()
                    ->numeric(),
                TextInput::make('bank_id')
                    ->required()
                    ->numeric(),
                TextInput::make('interest')
                    ->required()
                    ->numeric(),
                TextInput::make('duration')
                    ->required()
                    ->numeric(),
                Toggle::make('active')
                    ->required(),
                TextInput::make('created_by')
                    ->numeric(),
                TextInput::make('updated_by')
                    ->numeric(),
                TextInput::make('deleted_by')
                    ->numeric(),
            ]);
    }
}
