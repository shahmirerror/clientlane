<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    use Concerns\HasRecordLifecycle, HasFactory;

    protected $fillable = [
        'contact_id',
        'company_id',
        'title',
        'amount',
        'stage',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
