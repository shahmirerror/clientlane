<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactReportResource\Pages\CreateContactReport;
use App\Filament\Resources\ContactReportResource\Pages\EditContactReport;
use App\Filament\Resources\ContactReportResource\Pages\ListContactReports;
use App\Models\ContactReport;
use Filament\Actions\EditAction;
use Filament\Resources\Resource; // Assuming a ContactReport model exists
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ContactReportResource extends Resource
{
    protected static ?string $model = ContactReport::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user';

    protected static string|\UnitEnum|null $navigationGroup = 'Reports & Analytics';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // Define the form fields for the Contact Report
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Define the columns for the Contact Report table
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContactReports::route('/'),
            'create' => CreateContactReport::route('/create'),
            'edit' => EditContactReport::route('/{record}/edit'),
        ];
    }
}
