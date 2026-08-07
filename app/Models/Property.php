<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'user_id',

        'title',
        'description',
        'type',

        'full_address',
        'latitude',
        'longitude',

        'price_per_night',
        'cleaning_fee',
        'service_fee',

        'fixed_days',
        'check_in_time',
        'check_out_time',

        'max_guests',
        'bedrooms',
        'bathrooms',
        'beds',

        'amenities',
        'status',
    ];

    protected $casts = [
        'amenities' => 'array',
        'price_per_night' => 'decimal:2',
        'cleaning_fee' => 'decimal:2',
        'service_fee' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function reviews() 
    {
        return $this->hasMany(Review::class);
    }
}
