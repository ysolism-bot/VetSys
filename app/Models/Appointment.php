<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'pet_id',
        'client_id',
        'appointment_date',
        'reason',
        'status',
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
        'status' => 'string',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}