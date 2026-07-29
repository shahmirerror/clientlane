<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupportResource\Pages\CreateSupport;
use App\Filament\Resources\SupportResource\Pages\EditSupport;
use App\Filament\Resources\SupportResource\Pages\ListSupports;
use App\Models\Support;
use Filament\Resources\Resource;

class SupportResource extends Resource
{
    protected static ?string $model = Support::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-lifebuoy';

    protected static ?string $navigationLabel = 'Support';

    protected static string|\UnitEnum|null $navigationGroup = 'Support';

    public static function getPages(): array
    {
        return [
            'index' => ListSupports::route('/'),
            'create' => CreateSupport::route('/create'),
            'edit' => EditSupport::route('/{record}/edit'),
        ];
    }
}
