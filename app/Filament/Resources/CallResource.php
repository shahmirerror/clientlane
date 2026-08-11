<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CallResource\Pages\CreateCall;
use App\Filament\Resources\CallResource\Pages\EditCall;
use App\Filament\Resources\CallResource\Pages\ListCalls;
use App\Models\Call;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CallResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = Call::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-phone';

    protected static string|\UnitEnum|null $navigationGroup = 'Engagement';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('contact_id')
                ->relationship(
                    name: 'contact',
                    modifyQueryUsing: fn (Builder $query) => $query
                        ->select(['id', 'first_name', 'last_name'])
                        ->orderBy('first_name'),
                )
                ->getOptionLabelFromRecordUsing(fn ($record): string => $record->name)
                ->searchable(['first_name', 'last_name'])
                ->preload()
                ->required(),
            TextInput::make('duration')
                ->label('Duration (minutes)')
                ->nullable()
                ->numeric(),
            Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Pending',
                    'completed' => 'Completed',
                    'failed' => 'Failed',
                ])
                ->required()
                ->default('pending'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('contact.name')->label('Contact'),
                TextColumn::make('duration')->label('Duration'),
                TextColumn::make('status')->label('Status'),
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

    public static function getPages(): array
    {
        return [
            'index' => ListCalls::route('/'),
            'create' => CreateCall::route('/create'),
            'edit' => EditCall::route('/{record}/edit'),
        ];
    }
}
