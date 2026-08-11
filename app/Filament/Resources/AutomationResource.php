<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AutomationResource\Pages\ManageAutomations;
use App\Models\Automation;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class AutomationResource extends Resource
{
    use Concerns\HasResourcePermissions;
    use Concerns\HasStandardResourceTable;

    protected static ?string $model = Automation::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bolt';

    protected static string|\UnitEnum|null $navigationGroup = 'Tasks & Workflow';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255)->unique(ignoreRecord: true),
            KeyValue::make('conditions')->required()->columnSpanFull(),
            KeyValue::make('actions')->required()->columnSpanFull(),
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
        return ['index' => ManageAutomations::route('/')];
    }
}
