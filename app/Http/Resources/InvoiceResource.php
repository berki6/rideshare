<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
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
            'driverId' => $this->driver_id,
            'invoiceNumber' => $this->invoice_number,
            'amount' => $this->amount,
            'dueDate' => $this->due_date,
            'status' => $this->status,
            'paidAt' => $this->paid_at,
        ];
    }
}
