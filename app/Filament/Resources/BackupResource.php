<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BackupResource\Pages\CreateBackup;
use App\Filament\Resources\BackupResource\Pages\EditBackup;
use App\Filament\Resources\BackupResource\Pages\ListBackups;
use App\Models\Backup;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BackupResource extends Resource
{
    protected static ?string $model = Backup::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-server-stack';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Backup Name')
                ->required(),
            Textarea::make('description')
                ->label('Description')
                ->nullable(),
            DateTimePicker::make('created_at')
                ->label('Created At')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Backup Name'),
                TextColumn::make('created_at')->label('Created At'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBackups::route('/'),
            'create' => CreateBackup::route('/create'),
            'edit' => EditBackup::route('/{record}/edit'),
        ];
    }
}
