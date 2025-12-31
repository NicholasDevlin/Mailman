<?php

namespace App\Jobs;

use App\Mail\ScheduledTestMail;
use App\Models\MailImage;
use App\Models\User;
use App\Services\GenerateImageService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class GenerateImageAndSendEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $mailImage;
    /**
     * Create a new job instance.
     */
    public function __construct(MailImage $mailImage)
    {
        $this->mailImage = $mailImage;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $generatedImagePath = GenerateImageService::generateUserImage($user, $this->mailImage);
            Mail::to($user->email)->send(new ScheduledTestMail($user, $generatedImagePath));
        }

        Log::info('Emails sent successfully.');
    }
}
