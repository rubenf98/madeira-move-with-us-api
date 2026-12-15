<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourReservation extends Model
{
    protected $fillable = [
        "pickup",
        "date",
        "child_seats",
    ];
}
