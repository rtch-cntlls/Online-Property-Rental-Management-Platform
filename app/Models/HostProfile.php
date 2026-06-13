<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HostProfile extends Model
{
    protected $fillable = [
        'user_id',

        'full_name',
        'phone',
        'address',
        'birthday',
        'nationality',

        'id_type',
        'id_number',
        'id_document',
        'selfie_with_id',

        'host_bio',

        'payout_method',
        'gcash_number',
        'maya_number',
        'payout_qr_image',

        'status',
        'review_notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}