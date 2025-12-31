<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ScheduledTestMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;

    public string $generatedImagePath;

    public function __construct(User $user, string $generatedImagePath)
    {
        $this->user = $user;
        $this->generatedImagePath = $generatedImagePath;
    }

    public function build()
    {
        return $this->subject('Scheduled Email')
            ->view('emails.scheduled');
    }
}
