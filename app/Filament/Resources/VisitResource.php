<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VisitResource\Pages\CreateVisit;
use App\Filament\Resources\VisitResource\Pages\EditVisit;
use App\Filament\Resources\VisitResource\Pages\ListVisits;
use App\Models\Visit;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VisitResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = Visit::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-eye';

    protected static string|\UnitEnum|null $navigationGroup = 'Engagement';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('contact_id')->relationship('contact', 'email')->searchable()->preload(),
            Select::make('assigned_to')->relationship('assignee', 'email')->searchable()->preload(),
            TextInput::make('location')
                ->label('Location')
                ->required(),
            DateTimePicker::make('date_time')
                ->label('Date and Time')
                ->required(),
            Textarea::make('purpose')
                ->label('Purpose')
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('location')->label('Location'),
                TextColumn::make('contact.name')->label('Contact'),
                TextColumn::make('assignee.name')->label('Assigned to'),
                TextColumn::make('date_time')->label('Date and Time'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVisits::route('/'),
            'create' => CreateVisit::route('/create'),
            'edit' => EditVisit::route('/{record}/edit'),
        ];
    }
}
