<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BackupResource\Pages\CreateBackup;
use App\Filament\Resources\BackupResource\Pages\EditBackup;
use App\Filament\Resources\BackupResource\Pages\ListBackups;
use App\Models\Backup;
use App\Services\BackupService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class BackupResource extends Resource
{
    use Concerns\HasResourcePermissions;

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
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Backup Name'),
                TextColumn::make('created_at')->label('Created At'),
                TextColumn::make('status')->badge(),
                TextColumn::make('size')->formatStateUsing(fn (?int $state): string => $state ? number_format($state / 1024, 1).' KB' : '—'),
            ])
            ->recordActions([
                Action::make('download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->visible(fn (Backup $record): bool => $record->status === 'completed' && filled($record->file_path))
                    ->action(fn (Backup $record) => Storage::disk('local')->download($record->file_path)),
                Action::make('restore')
                    ->color('danger')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->requiresConfirmation()
                    ->visible(fn (Backup $record): bool => $record->status === 'completed' && filled($record->file_path))
                    ->modalDescription('Current CRM records will be replaced by this snapshot. This cannot be undone.')
                    ->action(fn (Backup $record) => app(BackupService::class)->restore($record))
                    ->successNotificationTitle('Backup restored'),
                EditAction::make(),
                DeleteAction::make(),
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
