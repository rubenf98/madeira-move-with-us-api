<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferReservation extends Model
{
    protected $fillable = [
        'direction',
        'pickup',
        'destination',
        'date',
        'flight_number',
        'child_seats'
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
