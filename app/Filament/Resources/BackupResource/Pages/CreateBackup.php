<?php

namespace App\Filament\Resources\BackupResource\Pages;

use App\Filament\Resources\BackupResource;
use App\Services\BackupService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateBackup extends CreateRecord
{
    protected static string $resource = BackupResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return app(BackupService::class)->create($data['name'], $data['description'] ?? null);
    }
}
