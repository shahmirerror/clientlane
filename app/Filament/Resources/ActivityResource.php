<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityResource\Pages\CreateActivity;
use App\Filament\Resources\ActivityResource\Pages\EditActivity;
use App\Filament\Resources\ActivityResource\Pages\ListActivities;
use App\Models\Activity;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ActivityResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = Activity::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Activities';

    protected static string|\UnitEnum|null $navigationGroup = 'Tasks & Workflow';

    protected static ?int $navigationSort = 1;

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
                    ->nullable(),

                Select::make('deal_id')
                    ->relationship(
                        name: 'deal',
                        modifyQueryUsing: fn (Builder $query) => $query->select(['id', 'title']),
                        titleAttribute: 'title'
                    )
                    ->searchable()
                    ->preload()
                    ->nullable(),

                Select::make('type')
                    ->options([
                        'task' => 'Task',
                        'call' => 'Call',
                        'event' => 'Event',
                    ])
                    ->required(),

                Textarea::make('description')
                    ->nullable(),

                DateTimePicker::make('scheduled_at')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('contact_id')->label('Contact ID'),
                TextColumn::make('type')->label('Type'),
                TextColumn::make('scheduled_at')->label('Scheduled At'),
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
            'index' => ListActivities::route('/'),
            'create' => CreateActivity::route('/create'),
            'edit' => EditActivity::route('/{record}/edit'),
        ];
    }
}
