<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Automation extends Model
{
    use Concerns\HasRecordLifecycle;

    protected $fillable = ['name', 'conditions', 'actions'];

    protected function casts(): array
    {
        return ['conditions' => 'array', 'actions' => 'array'];
    }
}
