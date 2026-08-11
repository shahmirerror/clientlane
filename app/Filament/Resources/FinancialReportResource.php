<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinancialReportResource\Pages\CreateFinancialReport;
use App\Filament\Resources\FinancialReportResource\Pages\EditFinancialReport;
use App\Filament\Resources\FinancialReportResource\Pages\ListFinancialReports;
use App\Models\FinancialReport;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource; // Assuming a FinancialReport model exists
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FinancialReportResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = FinancialReport::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-currency-dollar';

    protected static string|\UnitEnum|null $navigationGroup = 'Reports & Analytics';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            TextInput::make('total')->numeric()->required()->default(0)->prefix('$'),
            DatePicker::make('period_start')->required(),
            DatePicker::make('period_end')->required()->afterOrEqual('period_start'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('total')->money('USD')->sortable(),
                TextColumn::make('period_start')->date()->sortable(),
                TextColumn::make('period_end')->date()->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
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
