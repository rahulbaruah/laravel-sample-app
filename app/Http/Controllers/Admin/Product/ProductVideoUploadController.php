<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Product;

use App\Actions\Product\ProductVideoPosterIntermediary;
use App\Contracts\Product\ProductMediaInterface;
use App\DTO\Product\ProductMediaDTO;
use App\Enums\ScreenSizeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductVideoRequest;
use App\Http\Resources\MediaUploadResource;
use App\Services\ApiResponserService;
use Illuminate\Http\UploadedFile;

use function is_string;

class ProductVideoUploadController extends Controller
{
    const TEMP_FOLDER = 'tmp/videos/products';

    const TEMP_FOLDER_POSTER = 'tmp/videos/video_posters';

    public function __construct(
        private ProductMediaInterface $productMediaRepository
    ) {}

    /**
     * Handle the incoming request.
     * int $mediaId: Media Id for update, null for create
     */
    public function __invoke(ProductVideoRequest $request, ?int $mediaId = null)
    {
        $validatedRequest = (new ProductMediaDTO($request->validated()))->toArray();

        $productMediaXl = [];

        // No video only update the Alt field
        if (! (array_key_exists('video', $validatedRequest) && $validatedRequest['video'] !== null)) {
            $productMediaXl = $this->productMediaRepository
                ->updateMediaAlt(
                    $validatedRequest,
                    $mediaId
                );
        }

        $videoPath = '';
        $videoPosterPath = '';

        if (array_key_exists('video', $validatedRequest)) {
            $video = $validatedRequest['video'];
            unset($validatedRequest['video']);

            if ($video instanceof UploadedFile || (is_string($video) && is_uploaded_file($video))) {
                $originalName = pathinfo($video->getClientOriginalName(), PATHINFO_FILENAME);
                $nameWithOriginalExt = clean($originalName).'-'.uniqid().'.'.$video->extension();
                $video->move(storage_path(self::TEMP_FOLDER), $nameWithOriginalExt);
                $videoPath = storage_path(self::TEMP_FOLDER.'/'.$nameWithOriginalExt);
            }
        }

        if (array_key_exists('video_poster', $validatedRequest)) {
            $videoPoster = $validatedRequest['video_poster'];
            unset($validatedRequest['video_poster']);

            if ($videoPoster instanceof UploadedFile || (is_string($videoPoster) && is_uploaded_file($videoPoster))) {
                $originalName = pathinfo($videoPoster->getClientOriginalName(), PATHINFO_FILENAME);
                $nameWithOriginalExt = clean($originalName).'-'.uniqid().'.'.$videoPoster->extension();
                $videoPoster->move(storage_path(self::TEMP_FOLDER), $nameWithOriginalExt);
                $videoPosterPath = storage_path(self::TEMP_FOLDER.'/'.$nameWithOriginalExt);
            }
        }

        if ($videoPath) {
            if (! $mediaId) {
                $screenSizes = config('settings.screenSizes_video');

                // Generate filler entries for all screen sizes
                $fillerProductMedia = [];

                foreach ($screenSizes as $screenSize => $imgWidth) {
                    $tempUploadResult = [
                        'path' => '',
                        'screenSize' => $screenSize,
                        'width' => 0,
                        'height' => 0,
                        'mimeType' => '',
                    ];
                    $fillerProductMedia[$screenSize] = $this->productMediaRepository->updateOrCreate(
                        $validatedRequest,
                        $tempUploadResult,
                    );
                }

                $productMediaXl = $fillerProductMedia[ScreenSizeEnum::Xl->value];

                $mediaId = $productMediaXl->id;
            }

            // Video available in validated request
            // Video Poster not processed in this block

            dispatch(
                new \App\Jobs\Product\ProductVideoUploadJob(
                    $this->productMediaRepository,
                    $validatedRequest,
                    $videoPath,
                    $mediaId,
                )
            );

            // return (new ApiResponserService)->successResponse(message: __('Video is being processed.'), code: 202);
        }

        if ($videoPosterPath && $mediaId) {
            $productMediaXl = (new ProductVideoPosterIntermediary(
                $this->productMediaRepository,
                $validatedRequest,
                $videoPosterPath,
                $mediaId
            ))->execute();
        }

        // $mediaId can be any screenSize mediaId
        // Video Poster available in validated request

        if ($productMediaXl) {
            return new MediaUploadResource($productMediaXl);
        }
        if ($mediaId) {
            return new MediaUploadResource($this->productMediaRepository->find($mediaId));
        }

        return (new ApiResponserService)->errorResponse(message: __('No media uploaded.'), code: 400);
    }
}
