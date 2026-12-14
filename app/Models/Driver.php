<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'name',
        'age',
        'contact_number',
        'email',
        'license_number',
        'activity_status'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}