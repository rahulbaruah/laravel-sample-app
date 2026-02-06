<?php
declare(strict_types=1);

namespace App\Jobs;

use App\Mail\VerificationEmail;
use App\Models\User;
use App\Services\Api\Auth\EmailOtpService;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendEmailVerificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public User $user)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Mail::to($this->user->email)->send(new VerificationEmail($this->user));
        (new EmailOtpService)->sendOtp($this->user->email);
    }

    /**
     * Handle job failure.
     */
    public function failed(Exception $exception)
    {
        /* Log::error('Verification email failed for user: ' . $this->user->email, [
            'error' => $exception->getMessage()
        ]);

        // Optionally, notify an admin via email
        Mail::raw("Email verification failed for {$this->user->email}: {$exception->getMessage()}", function ($message) {
            $message->to('admin@example.com')
                    ->subject('Email Verification Job Failed');
        }); */
    }
}
