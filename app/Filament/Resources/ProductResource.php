<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages\ManageProducts;
use App\Models\Product;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class ProductResource extends Resource
{
    use Concerns\HasResourcePermissions;
    use Concerns\HasStandardResourceTable;

    protected static ?string $model = Product::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static string|\UnitEnum|null $navigationGroup = 'Sales & CRM';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255)->unique(ignoreRecord: true),
            TextInput::make('price')->required()->numeric()->minValue(0)->prefix('$'),
            Textarea::make('description')->maxLength(5000)->columnSpanFull(),
        ]);
    }

    protected static function tableColumns(): array
    {
        return [
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('price')->money('USD')->sortable(),
            TextColumn::make('updated_at')->dateTime()->sortable(),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageProducts::route('/')];
    }
}
