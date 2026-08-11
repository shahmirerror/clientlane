<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Backup extends Model
{
    use Concerns\HasRecordLifecycle, HasFactory;

    protected $fillable = [
        'name',
        'description',
        'file_path',
        'status',
        'size',
        'checksum',
        'completed_at',
    ];

    protected function casts(): array
    {
        return ['completed_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::forceDeleted(function (Backup $backup): void {
            if ($backup->file_path) {
                Storage::disk('local')->delete($backup->file_path);
            }
        });
    }
}
