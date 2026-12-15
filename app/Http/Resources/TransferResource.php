<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class TransferResource extends JsonResource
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
            'activity_id' =>  $this->activity->id,
            'name' =>   $this->activity->name,
            'description' => $this->activity->description,
            'base_price' => $this->activity->base_price,
            'prices' => $this->activity->prices,
            'type' => $this->type,
            'image' => $this->activity->image ? Storage::disk("local")->temporaryUrl($this->activity->image, now()->addMinutes(10)) : null,
            'created_at' => (string) $this->created_at,
        ];
    }
}
