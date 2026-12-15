<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        "type",
        "name",
        "description",
        "image",
        "base_price"
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function transfer()
    {
        return $this->hasOne(Transfer::class);
    }

    public function tour()
    {
        return $this->hasOne(Tour::class);
    }

    public function experience()
    {
        return $this->hasOne(Experience::class);
    }

    public function prices()
    {
        return $this->hasMany(ActivityPrice::class);
    }
}
