<?php

namespace App\Filament\Resources\CustomFieldResource\Pages;

use App\Filament\Resources\CustomFieldResource;
use App\Filament\Resources\Pages\ManageStandardRecords;

class ManageCustomFields extends ManageStandardRecords
{
    protected static string $resource = CustomFieldResource::class;
}
