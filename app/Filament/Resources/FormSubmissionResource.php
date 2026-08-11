<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormSubmissionResource\Pages\ListFormSubmissions;
use App\Models\FormSubmission;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FormSubmissionResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = FormSubmission::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static string|\UnitEnum|null $navigationGroup = 'Engagement';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('form.name')->searchable()->sortable(),
                TextColumn::make('submitter_email')->searchable()->placeholder('Anonymous'),
                TextColumn::make('response_summary')
                    ->label('Response')
                    ->state(fn (FormSubmission $record): string => json_encode($record->data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '—')
                    ->wrap()
                    ->limit(140),
                TextColumn::make('ip_address')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('form_id')->relationship('form', 'name')->label('Form'),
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
        return ['index' => ListFormSubmissions::route('/')];
    }
}
