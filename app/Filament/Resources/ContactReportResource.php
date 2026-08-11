<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactReportResource\Pages\CreateContactReport;
use App\Filament\Resources\ContactReportResource\Pages\EditContactReport;
use App\Filament\Resources\ContactReportResource\Pages\ListContactReports;
use App\Models\ContactReport;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource; // Assuming a ContactReport model exists
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactReportResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = ContactReport::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user';

    protected static string|\UnitEnum|null $navigationGroup = 'Reports & Analytics';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            DateTimePicker::make('generated_at')->default(now())->required(),
            Textarea::make('description')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('generated_at')->dateTime()->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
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
