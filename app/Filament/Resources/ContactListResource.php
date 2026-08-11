<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactListResource\Pages\ManageContactLists;
use App\Models\ContactList;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class ContactListResource extends Resource
{
    use Concerns\HasResourcePermissions;
    use Concerns\HasStandardResourceTable;

    protected static ?string $model = ContactList::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-list-bullet';

    protected static string|\UnitEnum|null $navigationGroup = 'Engagement';

    protected static ?string $modelLabel = 'contact list';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255)->unique(ignoreRecord: true),
            Textarea::make('description')->maxLength(5000)->columnSpanFull(),
        ]);
    }

    protected static function tableColumns(): array
    {
        return [
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('description')->limit(80),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageContactLists::route('/')];
    }
}
