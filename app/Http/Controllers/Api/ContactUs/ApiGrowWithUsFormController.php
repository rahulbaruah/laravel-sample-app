<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\ContactUs;

use App\DTO\ContactUs\GrowWithUsDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ContactUs\GrowWithUsStoreRequest;
use App\Mail\Api\ContactUs\GrowWithUsMessageSubmitted;
use App\Repositories\ApiRepositories\ContactUs\ApiGrowWithUsRepository;
use App\Services\ApiResponserService;
use Illuminate\Support\Facades\Mail;

class ApiGrowWithUsFormController extends Controller
{
    public function __construct(
        private ApiGrowWithUsRepository $apiGrowWithUsRepository
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(GrowWithUsStoreRequest $request)
    {
        $validated = $request->validated();

        $dto = new GrowWithUsDTO($validated);

        $model = $this->apiGrowWithUsRepository->store($dto);

        Mail::to(config('settings.support_mail'))->queue((new GrowWithUsMessageSubmitted($model))->onQueue('emails'));

        return (new ApiResponserService)->successResponse(message: __('Message Sent Successfully.'));
    }
}
