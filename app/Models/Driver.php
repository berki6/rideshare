<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    /** @use HasFactory<\Database\Factories\DriverFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'licence_number',
        'phone_number',
        'address',
        'city',
        'street_address',
        'vehicle_make',
        'vehicle_model',
        'vehicle_plate',
        'status'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function trips(){
        return $this->hasMany(Trip::class);
    }

    public function invoices()
    {
       return $this->hasMany(Invoice::class);
    }
}
