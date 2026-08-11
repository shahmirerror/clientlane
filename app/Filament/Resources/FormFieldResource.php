<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormFieldResource\Pages\ManageFormFields;
use App\Models\FormField;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class FormFieldResource extends Resource
{
    use Concerns\HasResourcePermissions;
    use Concerns\HasStandardResourceTable;

    protected static ?string $model = FormField::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bars-3-bottom-left';

    protected static string|\UnitEnum|null $navigationGroup = 'Engagement';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            Select::make('type')->required()->options([
                'text' => 'Text', 'number' => 'Number', 'select' => 'Select',
                'checkbox' => 'Checkbox', 'radio' => 'Radio', 'textarea' => 'Textarea',
                'datetime' => 'Date & time', 'file' => 'File',
            ]),
            KeyValue::make('config')->columnSpanFull(),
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
        return ['index' => ManageFormFields::route('/')];
    }
}
