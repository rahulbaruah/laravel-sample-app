<?php

declare(strict_types=1);

namespace App\Actions\ContactUs;

use App\Repositories\ApiRepositories\ContactUs\ApiContactUsRepository;
use Exception;
use Illuminate\Support\Facades\Storage;

class ContactUsFileUploadAction
{
    const BASE_PATH = 'private/contactus';

    public function __construct(private string $filePath, private int $contactUsMessageId) {}

    public function execute(): string
    {
        // $imageNameOriginalExt = $file->getClientOriginalName();
        $imageNameOriginalExt = basename($this->filePath);
        // $info = pathinfo($imageNameOriginalExt);
        // $extension = $info['extension'];

        $cloudStoragePath = self::BASE_PATH.'/'.$this->contactUsMessageId.'/'.$imageNameOriginalExt;
        $s3Path = Storage::cloud()->put($cloudStoragePath, file_get_contents($this->filePath));

        if (! $s3Path) {
            throw new Exception('File upload failed');
        }

        app(ApiContactUsRepository::class)->updateAttachments($cloudStoragePath, $this->contactUsMessageId);

        unlink($this->filePath);

        return $cloudStoragePath;
    }
}
