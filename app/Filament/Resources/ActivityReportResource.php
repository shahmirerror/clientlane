<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityReportResource\Pages;
use App\Filament\Resources\ActivityReportResource\Pages\CreateActivityReport;
use App\Filament\Resources\ActivityReportResource\Pages\EditActivityReport;
use App\Filament\Resources\ActivityReportResource\Pages\ListActivityReports; // Correct import for activity report pages
use App\Models\ActivityReport;
use Filament\Actions\EditAction;
use Filament\Resources\Resource; // Assuming an ActivityReport model exists
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ActivityReportResource extends Resource
{
    protected static ?string $model = ActivityReport::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static string|\UnitEnum|null $navigationGroup = 'Reports & Analytics';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // Define the form fields for the Activity Report
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Define the columns for the Activity Report table
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityReports::route('/'),
            'create' => CreateActivityReport::route('/create'),
            'edit' => EditActivityReport::route('/{record}/edit'),
        ];
    }
}
