<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'activity_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'confirmation_token',
        'passengers',
        'total_price',
        'date'
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function transferReservation()
    {
        return $this->hasMany(TransferReservation::class);
    }

    public function outboundTransfer()
    {
        return $this->hasOne(TransferReservation::class)
            ->where('direction', 'outbound');
    }

    public function returnTransfer()
    {
        return $this->hasOne(TransferReservation::class)
            ->where('direction', 'return');
    }

    public function tourReservation()
    {
        return $this->hasOne(TourReservation::class);
    }

    public function experienceReservation()
    {
        return $this->hasOne(ExperienceReservation::class);
    }

    public function createTransferReservation(array $data): void
    {
        $this->transferReservation()->create([
            'direction' => 'outbound',
            'pickup' => $data['pickup'],
            'destination' => $data['destination'],
            'date' => $data['date'],
            'flight_number' => $data['flight_number'] ?? null,
            'child_seats' => $data['child_seats'] ?? 0,
        ]);

        if ($data['has_return']) {
            $this->transferReservation()->create([
                'direction' => 'return',
                'pickup' => $data['destination'],
                'destination' => $data['pickup'],
                'date' => $data['return_date'],
                'flight_number' => $data['return_flight_number'] ?? null,
                'child_seats' => $data['child_seats'] ?? 0,
            ]);
        }
    }

    public function createTourReservation(array $data): void
    {
        $this->tourReservation()->create([
            'pickup' => $data['pickup'],
            'date' => $data['date'],
            'child_seats' => $data['child_seats'] ?? 0,
        ]);
    }

    public function createExperienceReservation(array $data): void
    {
        $this->experienceReservation()->create([
            // Experience-specific fields
        ]);
    }
}
