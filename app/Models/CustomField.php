<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomField extends Model
{
    use Concerns\HasRecordLifecycle;

    protected $fillable = ['name', 'type'];
}
