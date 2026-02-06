<?php

declare(strict_types=1);

namespace App\Services\Image;

use Exception;

class ImageTransformService
{
    public function convertToBase64($path)
    {
        try {
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = curl_get_file_contents($path);

            return 'data:image/'.$type.';base64,'.base64_encode($data);
        } catch (Exception $e) {
            // TODO: Send error to slack notification
        }
    }

    public function decodeBase64Image($base64_string)
    {
        try {
            $data = explode(',', $base64_string);
            $img = base64_decode($data[1], true);	// ----image data

            $info = getimagesizefromstring($img);

            $extensions = [
                'image/jpeg' => 'jpeg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
            ];

            $extension = $extensions[$info['mime']];

            return [
                'image' => $img,
                'extension' => $extension,
            ];
        } catch (Exception $e) {
            // TODO: Send error to slack notification
        }
    }
}
