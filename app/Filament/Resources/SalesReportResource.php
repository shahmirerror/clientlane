<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SalesReportResource\Pages\CreateSalesReport;
use App\Filament\Resources\SalesReportResource\Pages\EditSalesReport;
use App\Filament\Resources\SalesReportResource\Pages\ListSalesReports;
use App\Models\SalesReport;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource; // Assuming a SalesReport model exists
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SalesReportResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = SalesReport::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|\UnitEnum|null $navigationGroup = 'Reports & Analytics';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            TextInput::make('total_sales')->numeric()->required()->default(0)->prefix('$'),
            DatePicker::make('period_start')->required(),
            DatePicker::make('period_end')->required()->afterOrEqual('period_start'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('total_sales')->money('USD')->sortable(),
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
            'index' => ListSalesReports::route('/'),
            'create' => CreateSalesReport::route('/create'),
            'edit' => EditSalesReport::route('/{record}/edit'),
        ];
    }
}
