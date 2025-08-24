<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    /** @use HasFactory<\Database\Factories\InvoiceFactory> */
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'invoice_number',
        'amount',
        'due_date',
        'status',
        'paid_at',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
