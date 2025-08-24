<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverResource extends JsonResource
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
            'userId' => $this->user_id ?? null,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'status' => $this->status,
            'licenceNumber' => $this->licence_number,
            'phoneNumber' => $this->user ? $this->user->phone_number : null,
            'vehicleMake' => $this->vehicle_make,
            'vehicleModel' => $this->vehicle_model,
            'vehiclePlate' => $this->vehicle_plate,
            // nested user (when eager-loaded)
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}
