<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Employee extends Model
{
    use Concerns\HasRecordLifecycle, HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'department_id',
        'organization_id',
        'position',
        'hire_date',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    // Accessor for full name
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    protected static function booted(): void
    {
        static::saving(function (Employee $employee): void {
            if (! $employee->department_id || ! $employee->organization_id) {
                return;
            }

            $matches = Department::query()
                ->whereKey($employee->department_id)
                ->where('organization_id', $employee->organization_id)
                ->exists();

            if (! $matches) {
                throw ValidationException::withMessages([
                    'department_id' => 'The department must belong to the selected organization.',
                ]);
            }
        });
    }
}
