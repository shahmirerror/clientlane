<?php

namespace App\Filament\Resources\ApiDocumentationResource\Pages;

use App\Filament\Resources\ApiDocumentationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditApiDocumentation extends EditRecord
{
    protected static string $resource = ApiDocumentationResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
