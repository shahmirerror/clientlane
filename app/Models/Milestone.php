<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    use Concerns\HasRecordLifecycle, HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'due_date',
        'completed',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'completed' => 'boolean',
        ];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
