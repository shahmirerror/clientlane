<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use Concerns\HasRecordLifecycle, HasFactory;

    protected $fillable = [
        'contact_id',
        'assigned_to',
        'location',
        'date_time',
        'purpose',
        // Add other relevant fields
    ];

    protected function casts(): array
    {
        return ['date_time' => 'datetime'];
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
