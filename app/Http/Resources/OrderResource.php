<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'title' => $this->title,
            'pickup_date' => $this->pickup_date?->format('Y-m-d h:i A'),
            'dropoff_date' => $this->dropoff_date?->format('Y-m-d h:i A'),
            'pickup_address' => $this->pickup_address,
            'pickup_latitude' => $this->pickup_latitude,
            'pickup_longitude' => $this->pickup_longitude,
            'dropoff_address' => $this->dropoff_address,
            'dropoff_latitude' => $this->dropoff_latitude,
            'dropoff_longitude' => $this->dropoff_longitude,
            'status' => $this->status,
            'picked_receite' => $this->picked_receite,
            'delivered_receite' => $this->delivered_receite,
            'notes' => OrderNoteResource::collection($this->notes)
        ];
    }
}
