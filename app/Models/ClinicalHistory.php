<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicalHistory extends Model
{
    protected $guarded = [];

    protected $casts = [
        'consultation_date' => 'datetime',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function veterinarian()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
