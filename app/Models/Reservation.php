<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
       'user_id',
        'property_id',
        'check_in',
        'check_out',
        'guests',
        'message',
        'total_price',
        'host_earnings',
        'status',
        'transaction_reference',
        'paid_at',
        'payment_method'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'paid_at' => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}