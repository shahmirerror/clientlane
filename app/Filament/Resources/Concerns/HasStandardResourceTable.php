<?php

namespace App\Filament\Resources\Concerns;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

trait HasStandardResourceTable
{
    public static function table(Table $table): Table
    {
        return $table
            ->columns(static::tableColumns())
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    abstract protected static function tableColumns(): array;
}
