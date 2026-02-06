<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ApiEmailResetPasswordRequest;
use App\Repositories\ApiAuth\UserEmailAuthRepository;
use App\Services\ApiResponserService;
use Exception;

class ApiEmailResetPasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiEmailResetPasswordRequest $request)
    {
        $validated = $request->validated();

        try {
            $id = request()->user()->id;
            app(UserEmailAuthRepository::class)->updatePassword($id, $validated['password']);

            return (new ApiResponserService)
                ->successResponse(message: __('Password successfully changed.'));
        } catch (Exception $ex) {
            throw CustomException::internalException($ex->getMessage());
        }
    }
}
