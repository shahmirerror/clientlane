<?php

namespace App\Filament\Resources\WebhookResource\Pages;

use App\Filament\Resources\Pages\ManageStandardRecords;
use App\Filament\Resources\WebhookResource;

class ManageWebhooks extends ManageStandardRecords
{
    protected static string $resource = WebhookResource::class;
}
