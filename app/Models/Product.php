<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use Concerns\HasRecordLifecycle;

    protected $fillable = ['name', 'description', 'price'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }
}
