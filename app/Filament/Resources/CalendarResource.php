<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CalendarResource\Pages\CreateCalendar;
use App\Filament\Resources\CalendarResource\Pages\EditCalendar;
use App\Filament\Resources\CalendarResource\Pages\ListCalendars;
use App\Models\Calendar;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CalendarResource extends Resource
{
    protected static ?string $model = Calendar::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar';

    protected static string|\UnitEnum|null $navigationGroup = 'Tasks & Workflow';

    protected static ?string $navigationLabel = 'Calendar';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Title')
                ->required(),
            DateTimePicker::make('start')
                ->label('Start Time')
                ->required(),
            DateTimePicker::make('end')
                ->label('End Time')
                ->nullable(),
            Textarea::make('description')
                ->label('Description')
                ->nullable(),
            ColorPicker::make('color')
                ->label('Event Color'),
            Toggle::make('all_day')
                ->label('All Day Event')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Title'),
                TextColumn::make('start')->label('Start Time'),
                TextColumn::make('end')->label('End Time'),
                IconColumn::make('all_day')
                    ->boolean()
                    ->label('All Day'),
            ])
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

    // No changes needed, but ensure the getPages() method is correct
    public static function getPages(): array
    {
        return [
            'index' => ListCalendars::route('/'),
            'create' => CreateCalendar::route('/create'),
            'edit' => EditCalendar::route('/{record}/edit'),
        ];
    }

    // New method to render FullCalendar
    public static function renderFullCalendar()
    {
        return Calendar::all()->map(function ($event) {
            return [
                'title' => $event->title,
                'start' => $event->start->toIso8601String(),
                'end' => $event->end ? $event->end->toIso8601String() : null,
                'allDay' => $event->all_day,
                'color' => $event->color ?? '#3788d8',
            ];
        });
    }
}
