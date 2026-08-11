<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactList extends Model
{
    use Concerns\HasRecordLifecycle;

    protected $table = 'lists';

    protected $fillable = ['name', 'description'];
}
