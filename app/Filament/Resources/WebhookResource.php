<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WebhookResource\Pages\ManageWebhooks;
use App\Models\Webhook;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class WebhookResource extends Resource
{
    use Concerns\HasResourcePermissions;
    use Concerns\HasStandardResourceTable;

    protected static ?string $model = Webhook::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-signal';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('url')->required()->url()->maxLength(2048),
            TextInput::make('event')
                ->required()
                ->maxLength(255)
                ->helperText('For example: contact.created or deal.updated.'),
        ]);
    }

    protected static function tableColumns(): array
    {
        return [
            TextColumn::make('event')->searchable()->sortable(),
            TextColumn::make('url')->searchable()->limit(60),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageWebhooks::route('/')];
    }
}
