<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuditLogResource\Pages\ListAuditLogs;
use App\Models\AuditLog;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class AuditLogResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = AuditLog::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('user.email')->label('Actor')->searchable(),
                TextColumn::make('event')->badge()->sortable(),
                TextColumn::make('auditable_type')->label('Record type')->formatStateUsing(fn (string $state): string => class_basename($state))->searchable(),
                TextColumn::make('auditable_id')->label('Record ID')->sortable(),
                TextColumn::make('ip_address')->searchable(),
                TextColumn::make('old_values_summary')->label('Previous values')->state(fn (AuditLog $record): string => json_encode($record->old_values, JSON_UNESCAPED_SLASHES) ?: '—')->limit(80)->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('new_values_summary')->label('New values')->state(fn (AuditLog $record): string => json_encode($record->new_values, JSON_UNESCAPED_SLASHES) ?: '—')->limit(80),
            ])
            ->filters([
                SelectFilter::make('event')->options([
                    'created' => 'Created',
                    'updated' => 'Updated',
                    'deleted' => 'Deleted',
                    'restored' => 'Restored',
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return ['index' => ListAuditLogs::route('/')];
    }
}
