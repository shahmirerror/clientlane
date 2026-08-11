<?php

namespace App\Filament\Resources\EmailResource\Pages;

use App\Filament\Resources\EmailResource;
use App\Services\EmailDeliveryService;
use Filament\Resources\Pages\CreateRecord;

class CreateEmail extends CreateRecord
{
    protected static string $resource = EmailResource::class;

    protected function afterCreate(): void
    {
        if (in_array($this->record->status, ['queued', 'sent'], true)) {
            app(EmailDeliveryService::class)->queue($this->record);
        }
    }
}
