<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class HostApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $host;

    public function __construct($host)
    {
        $this->host = $host;
    }

    public function build()
    {
        return $this->subject('Host Application Approved')
                    ->view('emails.hostApproved');
    }
}
