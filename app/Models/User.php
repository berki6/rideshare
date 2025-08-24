<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone_number',
        'login_code',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'login_code',
        'remember_token',
    ];

    public function abilities()
    {
        return [
            'create:drivers',
            'read:drivers',
            'update:drivers',
            'delete:drivers',
            'create:invoices',
            'read:invoices',
            'update:invoices',
            'delete:invoices',
        ];
    }

    public function driver()
    {
        return $this->hasOne(Driver::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}
