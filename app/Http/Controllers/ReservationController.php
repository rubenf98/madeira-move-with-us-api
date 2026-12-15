<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReservationRequest $request)
    {
        $data = $request->validated();

        $reservation = DB::transaction(function () use ($data) {
            $reservation = Reservation::create(
                Arr::only($data, [
                    'activity_id',
                    'customer_name',
                    'customer_email',
                    'customer_phone',
                    'confirmation_token',
                    'passengers',
                    'total_price',
                    'date',
                ])
            );

            switch ($reservation->activity->type) {
                case 'transfer':
                    $reservation->createTransferReservation($data);
                    break;

                case 'tour':
                    $reservation->createTourReservation($data);
                    break;

                case 'experience':
                    $reservation->createExperienceReservation($data);
                    break;

                default:
                    throw new \InvalidArgumentException('Invalid activity type.');
            }

            return $reservation;
        });

        return new ReservationResource($reservation);
    }

    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reservation $reservation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reservation $reservation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        //
    }
}
