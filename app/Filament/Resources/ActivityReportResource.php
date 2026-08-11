<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityReportResource\Pages;
use App\Filament\Resources\ActivityReportResource\Pages\CreateActivityReport;
use App\Filament\Resources\ActivityReportResource\Pages\EditActivityReport;
use App\Filament\Resources\ActivityReportResource\Pages\ListActivityReports; // Correct import for activity report pages
use App\Models\ActivityReport;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource; // Assuming an ActivityReport model exists
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivityReportResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = ActivityReport::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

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
            'index' => ListActivityReports::route('/'),
            'create' => CreateActivityReport::route('/create'),
            'edit' => EditActivityReport::route('/{record}/edit'),
        ];
    }
}
