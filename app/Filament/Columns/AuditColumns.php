<?php

namespace App\Filament\Columns;

use Filament\Tables\Columns\TextColumn;

class AuditColumns
{
    public static function createdBy(): TextColumn
    {
        return TextColumn::make('createdBy.name')
            ->label('Created By')
            ->sortable()
            ->searchable()
            ->toggleable();
    }

    public static function updatedBy(): TextColumn
    {
        return TextColumn::make('updatedBy.name')
            ->label('Updated By')
            ->sortable()
            ->searchable()
            ->toggleable();
    }

    public static function deletedBy(): TextColumn
    {
        return TextColumn::make('deletedBy.name')
            ->label('Deleted By')
            ->sortable()
            ->searchable()
            ->toggleable()
            ->default('-');
    }

    public static function all(): array
    {
        return [
            self::createdBy(),
            self::updatedBy(),
            self::deletedBy(),
        ];
    }
}