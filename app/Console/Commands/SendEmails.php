<?php

namespace App\Console\Commands;

use App\Jobs\GenerateImageAndSendEmail;
use App\Mail\ScheduledTestMail;
use App\Models\MailImage;
use App\Models\User;
use App\Services\GenerateImageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendEmails extends Command
{
    protected $signature = 'emails:send';

    protected $description = 'Scheduled Emails';
    // run command from app.php
    public function handle(): void
    {
        $mailImage = MailImage::orderBy('id', 'desc')->first();

        dispatch(new GenerateImageAndSendEmail($mailImage));
    }
}
