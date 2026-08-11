<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    use Concerns\HasRecordLifecycle, HasFactory;

    protected $fillable = [
        'contact_id',
        'assigned_to',
        'subject',
        'date_time',
        'participants',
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
