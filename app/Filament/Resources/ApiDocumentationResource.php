<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApiDocumentationResource\Pages;
use App\Filament\Resources\ApiDocumentationResource\Pages\ListApiDocumentations;
use App\Models\ApiDocumentation; // Add the model import
use Filament\Resources\Resource; // Add pages import

class ApiDocumentationResource extends Resource
{
    protected static ?string $model = ApiDocumentation::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'API Documentation';

    protected static string|\UnitEnum|null $navigationGroup = 'Documentation';

    public static function getPages(): array
    {
        return [
            'index' => ListApiDocumentations::route('/'),
        ];
    }
}
