<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use Concerns\HasRecordLifecycle;

    protected $fillable = ['name'];
}
