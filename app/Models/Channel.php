<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Channel extends Model
{
    use Concerns\HasRecordLifecycle, HasFactory;

    protected $fillable = [
        'name',
        'type',
        'description',
    ];
}
