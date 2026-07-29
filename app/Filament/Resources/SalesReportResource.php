<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SalesReportResource\Pages\CreateSalesReport;
use App\Filament\Resources\SalesReportResource\Pages\EditSalesReport;
use App\Filament\Resources\SalesReportResource\Pages\ListSalesReports;
use App\Models\SalesReport;
use Filament\Actions\EditAction;
use Filament\Resources\Resource; // Assuming a SalesReport model exists
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class SalesReportResource extends Resource
{
    protected static ?string $model = SalesReport::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|\UnitEnum|null $navigationGroup = 'Reports & Analytics';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // Define the form fields for the Sales Report
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Define the columns for the Sales Report table
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSalesReports::route('/'),
            'create' => CreateSalesReport::route('/create'),
            'edit' => EditSalesReport::route('/{record}/edit'),
        ];
    }
}
