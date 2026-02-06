<?php
declare(strict_types=1);

namespace App\Jobs\ContactUs;

use App\Actions\ContactUs\ContactUsFileUploadAction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ContactUsFileUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;

    protected $contactUsMessageId;

    /**
     * Create a new job instance.
     */
    public function __construct(string $filePath, int $contactUsMessageId)
    {
        $this->filePath = $filePath;
        $this->contactUsMessageId = $contactUsMessageId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        (new ContactUsFileUploadAction($this->filePath, $this->contactUsMessageId))->execute();
        Storage::delete($this->filePath);
    }
}
