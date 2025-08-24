<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'tripId' => $this->id,
            'driverId' => $this->driver_id,
            'driver' => new DriverResource($this->whenLoaded('driver')),
            'userId' => $this->user_id,
            'user' => new UserResource($this->whenLoaded('user')),
            'isStarted' => $this->is_started,
            'isCompleted' => $this->is_completed,
            'origin' => $this->origin,
            'destination' => $this->destination,
            'destinationName' => $this->destination_name,
            'driverLocation' => $this->driver_location,
        ];
    }
}
