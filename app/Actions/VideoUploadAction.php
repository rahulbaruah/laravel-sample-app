<?php

declare(strict_types=1);

namespace App\Actions;

use App\Exceptions\CustomException;
use App\Services\VideoProcessingService;
use Exception;
use Storage;

class VideoUploadAction
{
    private VideoProcessingService $videoProcessingService;

    public function __construct(private string $basePath, private string $videoPath)
    {
        $this->videoProcessingService = new VideoProcessingService($videoPath);
    }

    /**
     * Resize Image and Upload to Storage
     *
     * @return array{
     *      path: string,
     *      screenSize: string,
     *      width: int,
     *      height: int,
     *      mimeType: string,
     *      screenshotPath: string
     * }
     *
     * @throws CustomException
     */
    public function execute(
        // string $video,
        string $type,
        int $primaryId,
        string $screenSize,
        // ?int $resizeWidth
    ) {
        $mimeType = mime_content_type($this->videoPath);

        $dimensions = $this->videoProcessingService->getVideoDimensions();
        $width = $dimensions['width'];
        $height = $dimensions['height'];

        $outputCompressedVideoPath = $this->videoProcessingService->compressVideo();

        $videoNameOriginalExt = basename($this->videoPath);
        // $info = pathinfo($videoNameOriginalExt);
        // $videoName = $info['filename'].self::EXTENSION;

        $destinationPathOriginalExt =
                        $this->basePath.'/'.$primaryId.'/'.$type.'/'.$screenSize.'/'.$videoNameOriginalExt;

        try {
            Storage::cloud()->put($destinationPathOriginalExt, file_get_contents($outputCompressedVideoPath));
        } catch (Exception $e) {
            throw new CustomException($e->getMessage());
        }

        $screenshotPath = $this->videoProcessingService->generateScreenshot();

        return [
            'path' => $destinationPathOriginalExt,
            'screenSize' => $screenSize,
            'width' => $width,
            'height' => $height,
            'mimeType' => $mimeType,
            'screenshotPath' => file_exists($screenshotPath) ? $screenshotPath : '',
        ];
    }
}
