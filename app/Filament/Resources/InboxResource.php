<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InboxResource\Pages\CreateInbox;
use App\Filament\Resources\InboxResource\Pages\EditInbox;
use App\Filament\Resources\InboxResource\Pages\ListInboxes;
use App\Models\Inbox;
use Filament\Resources\Resource;

class InboxResource extends Resource
{
    protected static ?string $model = Inbox::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-inbox';

    protected static ?string $navigationLabel = 'Inbox';

    protected static string|\UnitEnum|null $navigationGroup = 'Activities';

    public static function getPages(): array
    {
        return [
            'index' => ListInboxes::route('/'),
            'create' => CreateInbox::route('/create'),
            'edit' => EditInbox::route('/{record}/edit'),
        ];
    }
}
