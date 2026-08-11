<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(fn (Model $model) => $model->writeAuditLog('created', [], $model->getAttributes()));
        static::updated(fn (Model $model) => $model->writeAuditLog('updated', $model->getOriginal(), $model->getChanges()));
        static::deleted(fn (Model $model) => $model->writeAuditLog('deleted', $model->getOriginal(), []));
        static::restored(fn (Model $model) => $model->writeAuditLog('restored', [], $model->getAttributes()));
    }

    protected function writeAuditLog(string $event, array $oldValues, array $newValues): void
    {
        $excluded = ['password', 'remember_token', 'config'];

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'auditable_type' => $this->getMorphClass(),
            'auditable_id' => $this->getKey(),
            'event' => $event,
            'old_values' => Arr::except($oldValues, $excluded),
            'new_values' => Arr::except($newValues, $excluded),
            'ip_address' => app()->runningInConsole() ? null : request()->ip(),
            'user_agent' => app()->runningInConsole() ? null : request()->userAgent(),
        ]);
    }
}
