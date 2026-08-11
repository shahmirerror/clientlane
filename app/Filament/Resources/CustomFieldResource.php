<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomFieldResource\Pages\ManageCustomFields;
use App\Models\CustomField;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class CustomFieldResource extends Resource
{
    use Concerns\HasResourcePermissions;
    use Concerns\HasStandardResourceTable;

    protected static ?string $model = CustomField::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255)->unique(ignoreRecord: true),
            Select::make('type')->required()->options([
                'text' => 'Text', 'number' => 'Number', 'date' => 'Date',
                'boolean' => 'Boolean', 'select' => 'Select',
            ]),
        ]);
    }

    protected static function tableColumns(): array
    {
        return [
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('type')->badge()->sortable(),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageCustomFields::route('/')];
    }
}
