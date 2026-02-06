<?php
declare(strict_types=1);

namespace App\Services\FileDownload;

use Illuminate\Support\Facades\Storage;

use function is_string;

use Symfony\Component\HttpFoundation\StreamedResponse;

class FileDownloadService
{
    public function downloadFromCloud($path)
    {
        // Define the disk (configured in config/filesystems.php)
        $disk = Storage::cloud();

        // Check if the file exists
        if (! $disk->exists($path)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        // Stream the file as a response
        return new StreamedResponse(function () use ($disk, $path) {
            $stream = $disk->readStream($path);
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type' => $disk->mimeType($path),
            'Content-Disposition' => 'attachment; filename="'.basename($path).'"',
        ]);
    }

    public function getSignedUrl($path): false|string
    {
        // Validate that $path is a non-empty string
        if (! is_string($path) || trim($path) === '') {
            return false;
        }

        $disk = Storage::cloud();

        if (! $disk->exists($path)) {
            return false;
        }

        // Generate a temporary signed URL (valid for 5 minutes)
        return $disk->temporaryUrl($path, now()->addMinutes(5));
    }
}
