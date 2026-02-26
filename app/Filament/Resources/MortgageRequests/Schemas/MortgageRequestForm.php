<?php

namespace App\Filament\Resources\MortgageRequests\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MortgageRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('house_id')
                    ->required()
                    ->numeric(),
                TextInput::make('duration')
                    ->required()
                    ->numeric(),
                TextInput::make('interest_id')
                    ->required()
                    ->numeric(),
                TextInput::make('house_price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('bank_name')
                    ->required(),
                TextInput::make('interest')
                    ->required()
                    ->numeric(),
                TextInput::make('dp_total_amount')
                    ->required()
                    ->numeric(),
                TextInput::make('dp_percentage')
                    ->required()
                    ->numeric(),
                TextInput::make('loan_total_amount')
                    ->required()
                    ->numeric(),
                TextInput::make('loan_interest_total_amount')
                    ->required()
                    ->numeric(),
                TextInput::make('monthly_amount')
                    ->required()
                    ->numeric(),
                TextInput::make('status')
                    ->required(),
                TextInput::make('documents')
                    ->required(),
            ]);
    }
}
