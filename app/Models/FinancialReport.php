<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialReport extends Model
{
    use Concerns\HasRecordLifecycle, HasFactory;

    protected $fillable = [
        'title',
        'total',
        'period_start',
        'period_end',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'period_start' => 'date',
            'period_end' => 'date',
        ];
    }
}
