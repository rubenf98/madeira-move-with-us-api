<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    protected $fillable = [
        'activity_id',
        'is_custom',
        'is_full_day',
        'itinerary',
    ];

    protected $casts = [
        'is_custom' => 'boolean',
        'is_full_day' => 'boolean',
        'itinerary' => 'array',
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
