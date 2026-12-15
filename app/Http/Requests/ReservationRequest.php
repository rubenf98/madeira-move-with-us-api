<?php

namespace App\Http\Requests;

use App\Models\Activity;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    private function combineDateTime($date, $time)
    {
        if (
            !is_string($date) ||
            !is_string($time) ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)
        ) {
            return null;
        }

        try {
            return Carbon::parse($date)
                ->setTimeFromTimeString($time)
                ->format('Y-m-d H:i:s');
        } catch (\Exception $e) {
            return null;
        }
    }


    protected function isTransfer(): bool
    {
        $activity = Activity::with('transfer')->find($this->input('activity_id'));

        return $activity->transfer !== null;
    }

    private function calculatePrice($activity, $passengers, $date)
    {
        if (
            !$date ||
            !filter_var($passengers, FILTER_VALIDATE_INT) ||
            $passengers < 1 ||
            $passengers > 8
        ) {
            return null;
        }

        $time = Carbon::parse($date)->format('H:i:s');

        $price = $activity->prices
            ->first(function ($price) use ($passengers, $time) {

                // Check passenger range
                if (
                    $passengers < $price->min_passengers ||
                    $passengers > $price->max_passengers
                ) {
                    return false;
                }

                // Price without time restrictions
                if (!$price->start_time && !$price->end_time) {
                    return true;
                }

                if (!$price->start_time || !$price->end_time) {
                    return false;
                }

                // Time range within the same day
                if ($price->start_time <= $price->end_time) {
                    return $time >= $price->start_time &&
                        $time <= $price->end_time;
                }

                // Time range crossing midnight
                return $time >= $price->start_time ||
                    $time <= $price->end_time;
            });

        if (!$price) {
            return null;
        }

        return round((float) $price->price * $passengers, 2);
    }

    protected function prepareForValidation()
    {
        $activity = Activity::with('prices')->find(
            $this->input('activity_id')
        );

        $hasReturn = $this->boolean('has_return');
        $passengers = $this->input('passengers');

        // Format customer phone number
        $phone = $this->phone;

        if (is_array($phone)) {
            $phone = isset($phone['countryCode'],
            $phone['areaCode'],
            $phone['phoneNumber'])
                ? '+' . $phone['countryCode'] . ' ' .
                $phone['areaCode'] . ' ' .
                $phone['phoneNumber']
                : null;
        }

        // Combine dates and times
        $date = $this->combineDateTime(
            $this->date,
            $this->time
        );

        $returnDate = $hasReturn
            ? $this->combineDateTime(
                $this->return_date ?? $this->date,
                $this->return_time
            )
            : null;

        // Calculate journey prices
        $outboundPrice = $activity
            ? $this->calculatePrice($activity, $passengers, $date)
            : null;

        $returnPrice = $hasReturn
            ? ($activity
                ? $this->calculatePrice($activity, $passengers, $returnDate)
                : null)
            : 0;

        $totalPrice = $outboundPrice !== null && $returnPrice !== null
            ? round($outboundPrice + $returnPrice, 2)
            : null;

        $this->merge([
            // Customer information
            'customer_name' => $this->name,
            'customer_email' => $this->email,
            'customer_phone' => $phone,

            // Reservation information
            'confirmation_token' => Str::random(64),
            'child_seats' => $this->child_seats ?? 0,
            'has_return' => $hasReturn,
            'payment_status' => 'pending',

            // Outbound journey
            'date' => $date,
            'pickup' => $this->pickup,
            'destination' => $this->destination,
            'flight_number' => $this->flight_number ?? null,
            'outbound_price' => $outboundPrice,

            // Return journey
            'return_date' => $returnDate,
            'return_flight_number' => $hasReturn
                ? $this->return_flight_number
                : null,
            'return_price' => $returnPrice,

            // Total price
            'total_price' => $totalPrice,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'activity_id' => 'required|integer|exists:activities,id',
            'confirmation_token' => 'required',
            'payment_status' => 'required|in:pending',
            'total_price' => 'required',
            'has_return' => 'required|boolean',

            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'customer_email' => 'required|email',
            'passengers' => 'required|integer|min:1|max:15',
            'child_seats' => 'required|integer|min:0|lte:passengers',

            'date' => 'required|date|after:today',
            'pickup' => 'required|string',
            'destination' => [
                Rule::requiredIf(fn () => $this->isTransfer()),
                'nullable',
                'string',
            ],
            'flight_number' => 'nullable|string|max:20',

            'return_date' => 'nullable|date|after:today',
            'return_flight_number' => 'nullable|string|max:20',

        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422));
    }
}
