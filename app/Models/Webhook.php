<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Webhook extends Model
{
    use Concerns\HasRecordLifecycle;

    protected $fillable = ['url', 'event'];
}
