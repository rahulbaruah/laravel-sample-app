<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\ContactUs;

use App\Http\Controllers\Controller;
use App\Services\ApiResponserService;
use App\Services\FileDownload\FileDownloadService;
use Illuminate\Http\Request;

class AdminContactUsAttachmentController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        $path = $request->path;

        $signedUrl = (new FileDownloadService)->getSignedUrl($path);

        if (! $signedUrl) {
            return (new ApiResponserService)->errorResponse(
                message: 'File not found.',
                code: 404
            );
        }

        return (new ApiResponserService)->successResponse(
            data: ['url' => $signedUrl],
            message: 'Signed URL generated successfully.'
        );

        // return response()->json(['url' => $signedUrl]);
    }
}
