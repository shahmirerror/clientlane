<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InboxResource\Pages\CreateInbox;
use App\Filament\Resources\InboxResource\Pages\EditInbox;
use App\Filament\Resources\InboxResource\Pages\ListInboxes;
use App\Models\Inbox;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InboxResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = Inbox::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-inbox';

    protected static ?string $navigationLabel = 'Inbox';

    protected static string|\UnitEnum|null $navigationGroup = 'Activities';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('subject')->required()->maxLength(255),
            TextInput::make('sender')->required()->maxLength(255),
            DateTimePicker::make('received_at')->default(now()),
            Textarea::make('message')->required()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('subject')->searchable()->sortable(),
                TextColumn::make('sender')->searchable(),
                TextColumn::make('received_at')->dateTime()->sortable(),
            ])
            ->defaultSort('received_at', 'desc')
            ->recordActions([EditAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInboxes::route('/'),
            'create' => CreateInbox::route('/create'),
            'edit' => EditInbox::route('/{record}/edit'),
        ];
    }
}
