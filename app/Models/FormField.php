<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    use Concerns\HasRecordLifecycle;

    protected $fillable = ['type', 'name', 'config'];

    protected function casts(): array
    {
        return ['config' => 'array'];
    }
}
