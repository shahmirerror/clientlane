<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmailResource\Pages\CreateEmail;
use App\Filament\Resources\EmailResource\Pages\EditEmail;
use App\Filament\Resources\EmailResource\Pages\ListEmails;
use App\Models\Email;
use App\Services\EmailDeliveryService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EmailResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = Email::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-at-symbol';

    protected static string|\UnitEnum|null $navigationGroup = 'Engagement';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('contact_id')
                    ->relationship(
                        name: 'contact',
                        modifyQueryUsing: fn (Builder $query) => $query->select(['id', 'first_name', 'last_name'])->orderBy('first_name'),
                    )
                    ->getOptionLabelFromRecordUsing(fn ($record): string => $record->name)
                    ->searchable(['first_name', 'last_name'])
                    ->preload()
                    ->required(),

                TextInput::make('subject')
                    ->required()
                    ->maxLength(255),

                RichEditor::make('body')
                    ->required()
                    ->columnSpanFull(),

                DateTimePicker::make('sent_at')
                    ->nullable(),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'queued' => 'Queued',
                        'sent' => 'Sent',
                        'failed' => 'Failed',
                    ])
                    ->default('draft')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('contact.name')->label('Contact')->searchable(['first_name', 'last_name']),
                TextColumn::make('subject')->searchable()->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('sent_at')->dateTime()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('send')
                    ->icon('heroicon-o-paper-airplane')
                    ->requiresConfirmation()
                    ->visible(fn (Email $record): bool => ! in_array($record->status, ['queued', 'sent'], true))
                    ->action(fn (Email $record) => app(EmailDeliveryService::class)->queue($record))
                    ->successNotificationTitle('Email queued'),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmails::route('/'),
            'create' => CreateEmail::route('/create'),
            'edit' => EditEmail::route('/{record}/edit'),
        ];
    }
}
