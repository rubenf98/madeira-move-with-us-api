<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'activity' => $this->activity,
            'customer_name' =>  $this->customer_name,
            'customer_phone' => $this->customer_phone,
            'customer_email' => $this->customer_email,
            'passengers' => $this->passengers,
            'date' => $this->date->format('Y-m-d'),
            'time' => $this->date->format('H:i'),
            'total_price' => $this->total_price,
            'payment_status' => $this->payment_status,
            'confirmed_at' => $this->confirmed_at,
            'created_at' => (string) $this->created_at,
            'transfer' => $this->when(
                $this->activity->type === 'transfer',
                fn () => $this->transferReservation
            ),
            'tour' => $this->when(
                $this->activity->type === 'tour',
                fn () => $this->tourReservation
            ),
            'experience' => $this->when(
                $this->activity->type === 'experience',
                fn () => $this->experienceReservation
            ),
        ];
    }
}
