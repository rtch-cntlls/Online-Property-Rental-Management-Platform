<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{

    protected $fillable = [
        'site_name',
        'site_logo',
        'favicon',
        'tagline',
        'contact_email',
        'contact_phone',
        'default_timezone',
        'default_currency',
        'enable_email_notifications',
        'enable_sms_notifications',
        'maintenance_message',
        'maintenance_mode'
    ];
}
