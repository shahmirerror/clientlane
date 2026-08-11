<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TemplateResource\Pages\ManageTemplates;
use App\Models\Template;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class TemplateResource extends Resource
{
    use Concerns\HasResourcePermissions;
    use Concerns\HasStandardResourceTable;

    protected static ?string $model = Template::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|\UnitEnum|null $navigationGroup = 'Engagement';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255)->unique(ignoreRecord: true),
            Textarea::make('content')->required()->rows(12)->columnSpanFull(),
        ]);
    }

    protected static function tableColumns(): array
    {
        return [
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('content')->limit(80),
            TextColumn::make('updated_at')->dateTime()->sortable(),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageTemplates::route('/')];
    }
}
