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
            'userId' => $this->user_id,
            'licenceNumber' => $this->licence_number,
            'phoneNumber' => $this->user ? $this->user->phone_number : null, // Safely access phone_number
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'vehicleMake' => $this->vehicle_make,
            'vehicleModel' => $this->vehicle_model,
            'vehiclePlate' => $this->vehicle_plate,
            'status' => $this->status,

            // Include related user data if needed
            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'phone_number' => $this->user->phone_number,
                ];
            }),
        ];
    }
}
