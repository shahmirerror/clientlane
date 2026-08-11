<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DashboardResource\Pages\ManageDashboards;
use App\Models\Dashboard;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class DashboardResource extends Resource
{
    use Concerns\HasResourcePermissions;
    use Concerns\HasStandardResourceTable;

    protected static ?string $model = Dashboard::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255)->unique(ignoreRecord: true),
            KeyValue::make('settings')->columnSpanFull(),
        ]);
    }

    protected static function tableColumns(): array
    {
        return [
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('updated_at')->dateTime()->sortable(),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageDashboards::route('/')];
    }
}
