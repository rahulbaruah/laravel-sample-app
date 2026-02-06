<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\ScreenSizeEnum;
use App\Exceptions\CustomException;
use App\Services\ImageProcessingService;
use Exception;
use Illuminate\Support\Facades\Storage;

class MediaUploadAction
{
    const EXTENSION = '.webp';

    const MIME_TYPE = 'image/webp';

    // const BASE_PATH = 'public/products';

    public function __construct(private string $basePath) {}

    /**
     * Resize Image and Upload to Storage
     *
     * @return array{
     *     path: string,
     *     screenSize: string,
     *     width: int,
     *     height: int,
     *     mimeType: string
     * }
     *
     * @throws CustomException
     */
    public function execute(
        string $image,
        string $type,
        int $primaryId,
        string $screenSize,
        ?int $resizeWidth = 0,
    ) {
        /* if ($image instanceof UploadedFile || (is_string($image) && is_uploaded_file($image))) {
            $mimeType = $image->getClientMimeType();
            [$width, $height] = getimagesize($image->getRealPath());

            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $imageNameOriginalExt = clean($originalName).'-'.time().'.'.$image->extension();
            $imageName = clean($originalName).'-'.time().self::EXTENSION;

            $realPath = $image->getRealPath();
        } */

        $mimeType = mime_content_type($image);
        [$width, $height] = getimagesize($image);

        $imageNameOriginalExt = basename($image);
        $info = pathinfo($imageNameOriginalExt);
        $imageName = $info['filename'].self::EXTENSION;

        $realPath = $image;

        $folderPath = $this->basePath.'/'.$primaryId.'/'.$type.'/'.$screenSize;

        $destinationPathOriginalExt =
                        $folderPath.'/'.$imageNameOriginalExt;
        $destinationPath = $folderPath.'/'.$imageName;

        try {
            if ($screenSize === ScreenSizeEnum::Original->value) {
                // Note: Original image upload without any conversion and same extension
                $destinationPath = $destinationPathOriginalExt;
                // Get from local path
                Storage::cloud()->put($destinationPath, file_get_contents($realPath));
            } elseif ($screenSize === ScreenSizeEnum::Full->value) {
                // Convert image format with full width
                $imageProcessDetails = (new ImageProcessingService)->thumbnailBuffer($realPath, self::EXTENSION);

                Storage::cloud()->put(
                    $destinationPath,
                    $imageProcessDetails['buffer']
                );

                $width = $imageProcessDetails['width'];
                $height = $imageProcessDetails['height'];

                $mimeType = self::MIME_TYPE;
            } else {
                if ($resizeWidth) {
                    $imageProcessDetails = (new ImageProcessingService)
                        ->thumbnailBuffer($realPath, self::EXTENSION, $resizeWidth);

                    Storage::cloud()->put(
                        $destinationPath,
                        $imageProcessDetails['buffer']
                    );

                    $width = $imageProcessDetails['width'];
                    $height = $imageProcessDetails['height'];

                    $mimeType = self::MIME_TYPE;
                } else {
                    throw new CustomException('Resize width not available');
                }
            }

            // if (! Storage::cloud()->exists($destinationPath)) {
            //     throw FileUploadException::uploadError();
            // }
        } catch (Exception $e) {
            throw new CustomException($e->getMessage());
        }

        // $cloud_path = Storage::cloud()->url($destinationPath);

        return [
            'path' => $destinationPath,
            'screenSize' => $screenSize,
            'width' => $width,
            'height' => $height,
            'mimeType' => $mimeType,
        ];
    }
}
