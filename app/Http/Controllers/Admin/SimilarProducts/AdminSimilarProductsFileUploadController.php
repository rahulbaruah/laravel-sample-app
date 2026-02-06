<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\SimilarProducts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SimilarProductsBulkUploadRequest;
use App\Imports\Admin\SimilarProductsBulkImport;
use App\Services\ApiResponserService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class AdminSimilarProductsFileUploadController extends Controller
{
    public function __construct()
    {
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(SimilarProductsBulkUploadRequest $request)
    {
        $validatedRequest = $request->validated();
        $file = $validatedRequest['file'];

        if ($file instanceof UploadedFile) {
            // Push the file to AWS S3 bucket
            // Add timestamp to filename
            $timestamp = now()->format('YmdHis');
            $originalName = $file->getClientOriginalName();
            $newFileName = $timestamp.'_'.$originalName;
            Storage::cloud()->putFileAs('similar_products_uploads', $file, $newFileName);

            // $file->move(storage_path('tmp/similar_products_uploads'), $file->getClientOriginalName());
            // $file_path = storage_path('tmp/similar_products_uploads/' . $file->getClientOriginalName());
            Excel::import(new SimilarProductsBulkImport, $file);

            return (new ApiResponserService)->successResponse(message: __('Similar products bulk processing started.'));
        }

        return (new ApiResponserService)->errorResponse(message: __('Invalid file upload.'), code: 422);
    }
}
