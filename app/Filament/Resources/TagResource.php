<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TagResource\Pages\ManageTags;
use App\Models\Tag;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class TagResource extends Resource
{
    use Concerns\HasResourcePermissions;
    use Concerns\HasStandardResourceTable;

    protected static ?string $model = Tag::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255)->unique(ignoreRecord: true),
        ]);
    }

    protected static function tableColumns(): array
    {
        return [TextColumn::make('name')->searchable()->sortable()];
    }

    public static function getPages(): array
    {
        return ['index' => ManageTags::route('/')];
    }
}
