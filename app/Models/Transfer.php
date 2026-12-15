<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    protected $fillable = [
        "activity_id",
        "type",
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
