<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Form extends Model
{
    use Concerns\HasRecordLifecycle, HasFactory;

    protected $fillable = [
        'name',
        'fields',
    ];

    protected function casts(): array
    {
        return [
            'fields' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Form $form): void {
            $usedKeys = [];

            $form->fields = collect($form->fields ?? [])->map(function (array $field) use (&$usedKeys): array {
                $data = $field['data'] ?? [];
                $requestedKey = str_replace('-', ' ', $data['name'] ?? $data['label'] ?? 'field');
                $baseKey = Str::snake($requestedKey) ?: 'field';
                $key = $baseKey;
                $suffix = 2;

                while (in_array($key, $usedKeys, true)) {
                    $key = "{$baseKey}_{$suffix}";
                    $suffix++;
                }

                $usedKeys[] = $key;
                $field['data'] = [...$data, 'name' => $key];

                return $field;
            })->values()->all();
        });
    }

    public function submissions()
    {
        return $this->hasMany(FormSubmission::class);
    }
}
