<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmailResource\Pages\CreateEmail;
use App\Filament\Resources\EmailResource\Pages\EditEmail;
use App\Filament\Resources\EmailResource\Pages\ListEmails;
use App\Models\Email;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EmailResource extends Resource
{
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
                //
            ])
            ->filters([
                //
            ])
            ->recordActions([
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
