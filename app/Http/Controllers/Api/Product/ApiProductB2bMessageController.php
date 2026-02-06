<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Product;

use App\DTO\Product\ProductB2bMessageDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Product\ProductB2bMessageRequest;
use App\Mail\Api\ProductB2b\ProductB2bMessageAcknowledgement;
use App\Mail\Api\ProductB2b\ProductB2bMessageSubmitted;
use App\Repositories\ApiRepositories\Product\ApiProductB2bMessageRepository;
use App\Services\ApiResponserService;
use Illuminate\Support\Facades\Mail;

class ApiProductB2bMessageController extends Controller
{
    public function __construct(
        private ApiProductB2bMessageRepository $productB2bMessageRepository
    ) {
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(ProductB2bMessageRequest $request, int $id)
    {
        $validatedArr = $request->validated();

        $validatedArr['product_id'] = $id;

        $user = auth('sanctum')->user();

        if ($user) {
            $validatedArr['user_id'] = $user->id;
            $validatedArr['name'] = $user->name;
            $validatedArr['email'] = $user->email;
        }

        $productB2bMessage = $this->productB2bMessageRepository->store(new ProductB2bMessageDTO($validatedArr));

        // return new ProductB2bMessageAcknowledgement($productB2bMessage);

        Mail::to(config('settings.support_mail'))->queue((new ProductB2bMessageSubmitted($productB2bMessage))->onQueue('emails'));

        Mail::to($productB2bMessage->email)->queue((new ProductB2bMessageAcknowledgement($productB2bMessage))->onQueue('emails'));

        return (new ApiResponserService)->successResponse(message: __('Request successfully.'));
    }
}
