<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApiDocumentationResource\Pages\CreateApiDocumentation;
use App\Filament\Resources\ApiDocumentationResource\Pages\EditApiDocumentation;
use App\Filament\Resources\ApiDocumentationResource\Pages\ListApiDocumentations;
use App\Models\ApiDocumentation;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ApiDocumentationResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = ApiDocumentation::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'API Documentation';

    protected static string|\UnitEnum|null $navigationGroup = 'Documentation';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            Select::make('method')
                ->options(array_combine(
                    ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'],
                    ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'],
                ))
                ->required(),
            TextInput::make('endpoint')->required()->maxLength(255),
            Textarea::make('description')->columnSpanFull(),
            KeyValue::make('parameters')->columnSpanFull(),
            KeyValue::make('response')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('method')->badge()->sortable(),
                TextColumn::make('endpoint')->searchable(),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('updated_at')->dateTime()->sortable(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListApiDocumentations::route('/'),
            'create' => CreateApiDocumentation::route('/create'),
            'edit' => EditApiDocumentation::route('/{record}/edit'),
        ];
    }
}
