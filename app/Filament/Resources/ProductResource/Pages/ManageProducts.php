<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\Pages\ManageStandardRecords;
use App\Filament\Resources\ProductResource;

class ManageProducts extends ManageStandardRecords
{
    protected static string $resource = ProductResource::class;
}
