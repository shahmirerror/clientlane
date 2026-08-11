<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Support extends Model
{
    use Concerns\HasRecordLifecycle, HasFactory;

    protected $fillable = [
        'subject',
        'message',
        'status',
        'priority',
    ];
}
