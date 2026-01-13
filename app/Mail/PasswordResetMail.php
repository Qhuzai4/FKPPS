<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; // 1. Add this import
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

// 2. Add "implements ShouldQueue" to the class
class PasswordResetMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $newPassword;

    public function __construct($user, $newPassword)
    {
        $this->user = $user;
        $this->newPassword = $newPassword;
    }

    public function build()
    {
        return $this->view('emails.password-reset')
            ->subject('Your FKPPS Password has been Reset');
    }
}
