<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class BackupService
{
    private const TABLES = [
        'companies',
        'contacts',
        'deals',
        'projects',
        'activities',
        'tasks',
        'notes',
        'emails',
        'forms',
        'leads',
        'meetings',
        'visits',
        'calls',
        'channels',
        'organizations',
        'departments',
        'employees',
        'calendars',
        'milestones',
        'supports',
        'inboxes',
        'campaigns',
        'products',
        'reports',
        'dashboards',
        'tags',
        'custom_fields',
        'webhooks',
        'templates',
        'automations',
        'lists',
        'form_fields',
        'activity_reports',
        'api_documentations',
        'contact_reports',
        'financial_reports',
        'sales_reports',
        'form_submissions',
    ];

    public function create(string $name, ?string $description = null): Backup
    {
        $backup = Backup::query()->create([
            'name' => $name,
            'description' => $description,
            'status' => 'processing',
        ]);

        $payload = [
            'format' => 1,
            'created_at' => now()->toIso8601String(),
            'tables' => [],
        ];

        foreach (self::TABLES as $table) {
            $payload['tables'][$table] = DB::table($table)->orderBy('id')->get()->map(fn (object $row): array => (array) $row)->all();
        }

        $encrypted = Crypt::encryptString(json_encode($payload, JSON_THROW_ON_ERROR));
        $path = 'backups/'.now()->format('Ymd-His').'-'.Str::uuid().'.crm';
        Storage::disk('local')->put($path, $encrypted);

        $backup->update([
            'file_path' => $path,
            'status' => 'completed',
            'size' => Storage::disk('local')->size($path),
            'checksum' => hash('sha256', $encrypted),
            'completed_at' => now(),
        ]);

        return $backup->refresh();
    }

    public function restore(Backup $backup): void
    {
        if ($backup->status !== 'completed' || blank($backup->file_path) || ! Storage::disk('local')->exists($backup->file_path)) {
            throw new RuntimeException('The backup file is not available for restore.');
        }

        $encrypted = Storage::disk('local')->get($backup->file_path);

        if (! hash_equals((string) $backup->checksum, hash('sha256', $encrypted))) {
            throw new RuntimeException('Backup checksum validation failed.');
        }

        $payload = json_decode(Crypt::decryptString($encrypted), true, flags: JSON_THROW_ON_ERROR);

        if (($payload['format'] ?? null) !== 1 || ! is_array($payload['tables'] ?? null)) {
            throw new RuntimeException('Unsupported backup format.');
        }

        Schema::disableForeignKeyConstraints();

        try {
            DB::transaction(function () use ($payload): void {
                foreach (array_reverse(self::TABLES) as $table) {
                    DB::table($table)->delete();
                }

                foreach (self::TABLES as $table) {
                    foreach (array_chunk($payload['tables'][$table] ?? [], 500) as $chunk) {
                        if ($chunk !== []) {
                            DB::table($table)->insert($chunk);
                        }
                    }
                }
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}
