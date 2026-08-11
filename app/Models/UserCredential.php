<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCredential extends Model
{
    // use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'auth_type',
        'config',
    ];

    protected function casts(): array
    {
        return [
            'config' => 'encrypted:array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
