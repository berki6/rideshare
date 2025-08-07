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
        // return parent::toArray($request);
        return [
            'id' => $this->id,
            'userId' => $this->user_id,
            'licenceNumber'=> $this->licence_number,
            'phone' => $this->phone,
            'address'=> $this->address,
            'city'=> $this->city,
            'streetAddress'=> $this->street_address,
            'vehicleMake'=> $this->vehicle_make,
            'vehicleModel'=> $this->vehicle_model,
            'vehiclePlate'=> $this->vehicle_plate,
            'status' => $this->status
        ];
    }
}
