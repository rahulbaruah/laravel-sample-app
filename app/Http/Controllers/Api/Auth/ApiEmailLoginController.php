<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Actions\Auth\ApiLogin\EmailLoginApiAction;
use App\Exceptions\Api\Auth\ApiLoginException;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ApiEmailLoginRequest;
use App\Http\Resources\AuthTokenResource;
use App\Services\ApiResponserService;

class ApiEmailLoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiEmailLoginRequest $request)
    {
        $validated = $request->validated();

        try {
            $authToken = app(EmailLoginApiAction::class)
                ->execute($validated['email'], $validated['password']);

            return new AuthTokenResource([
                'auth_token' => $authToken,
            ]);
        } catch (ApiLoginException $ex) {
            // throw ApiLoginException::invalidPassword();
            return (new ApiResponserService)
                ->errorResponse(message: __('auth.invalid_password'), code: 422);
        } catch (CustomException $ex) {
            throw CustomException::internalException($ex->getMessage());
        }
    }
}
