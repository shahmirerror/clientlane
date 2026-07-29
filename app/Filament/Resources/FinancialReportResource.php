<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinancialReportResource\Pages\CreateFinancialReport;
use App\Filament\Resources\FinancialReportResource\Pages\EditFinancialReport;
use App\Filament\Resources\FinancialReportResource\Pages\ListFinancialReports;
use App\Models\FinancialReport;
use Filament\Actions\EditAction;
use Filament\Resources\Resource; // Assuming a FinancialReport model exists
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class FinancialReportResource extends Resource
{
    protected static ?string $model = FinancialReport::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-currency-dollar';

    protected static string|\UnitEnum|null $navigationGroup = 'Reports & Analytics';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // Define the form fields for the Financial Report
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Define the columns for the Financial Report table
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFinancialReports::route('/'),
            'create' => CreateFinancialReport::route('/create'),
            'edit' => EditFinancialReport::route('/{record}/edit'),
        ];
    }
}
