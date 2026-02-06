<?php

declare(strict_types=1);

namespace App\Actions;

use App\Exceptions\CustomException;
use App\Services\ImageProcessingService;
use Exception;
use Storage;

class VideoPosterUploadAction
{
    const EXTENSION = '.webp';

    const MIME_TYPE = 'image/webp';

    public function __construct(private string $basePath)
    {
    }

    public function execute(
        ?string $videoPoster,
        string $type,
        int $primaryId,
        string $screenSize,
        ?int $resizeWidth = 0,
    ) {
        // ---------Video Poster----------
        $mimeType = mime_content_type($videoPoster);
        [$videoPosterWidth, $videoPosterHeight] = getimagesize($videoPoster);

        $imageNameOriginalExt = basename($videoPoster);
        $info = pathinfo($imageNameOriginalExt);
        $imageName = $info['filename'].self::EXTENSION;

        $realPath = $videoPoster;

        $folderPath = $this->basePath.'/'.$primaryId.'/'.$type.'/'.$screenSize.'/video_poster';

        $destinationVideoPosterPathOriginalExt =
                        $folderPath.'/'.$imageNameOriginalExt;
        $destinationVideoPosterPath = $folderPath.'/'.$imageName;

        try {
            // $destinationPath = $destinationVideoPosterPathOriginalExt;
            // // Get from local path
            // Storage::cloud()->put($destinationPath, file_get_contents($realPath));

            // Does not work with webp conversion
            // $options = [
            //     'Q' => 75,
            //     'optimize_coding' => true,
            // ];

            if ($screenSize === 'original') {
                // Note: Original image upload without any conversion and same extension
                $destinationVideoPosterPath = $destinationVideoPosterPathOriginalExt;
                // Get from local path
                Storage::cloud()->put($destinationVideoPosterPath, file_get_contents($realPath));
            } elseif ($screenSize === 'full') {
                // Convert image format with full width
                $imageProcessDetails = (new ImageProcessingService)
                    ->thumbnailBuffer(
                        filePath: $realPath,
                        extension: self::EXTENSION
                    );

                Storage::cloud()->put(
                    $destinationVideoPosterPath,
                    $imageProcessDetails['buffer']
                );

                $videoPosterWidth = $imageProcessDetails['width'];
                $videoPosterHeight = $imageProcessDetails['height'];

            // $mimeType = self::MIME_TYPE;
            } else {
                if ($resizeWidth) {
                    $imageProcessDetails = (new ImageProcessingService)
                        ->thumbnailBuffer(
                            filePath: $realPath,
                            extension: self::EXTENSION,
                            resizeWidth: $resizeWidth
                        );

                    Storage::cloud()->put(
                        $destinationVideoPosterPath,
                        $imageProcessDetails['buffer']
                    );

                    $videoPosterWidth = $imageProcessDetails['width'];
                    $videoPosterHeight = $imageProcessDetails['height'];

                // $mimeType = self::MIME_TYPE;
                } else {
                    throw new CustomException('Resize width not available');
                }
            }
        } catch (Exception $e) {
            throw new CustomException($e->getMessage());
        }

        return [
            'video_poster' => $destinationVideoPosterPath,
            'video_poster_width' => $videoPosterWidth,
            'video_poster_height' => $videoPosterHeight,
        ];
    }
}
