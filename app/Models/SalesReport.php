<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesReport extends Model
{
    use Concerns\HasRecordLifecycle, HasFactory;

    protected $fillable = [
        'title',
        'total_sales',
        'period_start',
        'period_end',
    ];

    protected function casts(): array
    {
        return [
            'total_sales' => 'decimal:2',
            'period_start' => 'date',
            'period_end' => 'date',
        ];
    }
}
