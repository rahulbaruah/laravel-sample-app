<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Actions\Auth\ApiLogin\PasswordLoginApiAction;
use App\Actions\Auth\ApiLogin\PhoneOtpLoginApiAction;
use App\Exceptions\Api\Auth\ApiLoginException;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ApiLoginRequest;
use App\Http\Resources\AuthTokenResource;
use App\Services\ApiResponserService;
use Exception;

class ApiPhoneLoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiLoginRequest $request)
    {
        $validated = $request->validated();

        $authToken = '';

        try {
            if ($request->has('login_token')) {
                $authToken = app(PhoneOtpLoginApiAction::class)
                    ->execute($validated['login_token'], $validated['phone']);
            } elseif ($request->has('password')) {
                $authToken = app(PasswordLoginApiAction::class)
                    ->execute($validated['phone'], $validated['password']);
            }

            return new AuthTokenResource([
                'auth_token' => $authToken,
            ]);
        }
        // (Rahul) Commented exception details due to security concerns
        // catch (InvalidTokenException $ex) {
        //     throw InvalidTokenException::invalidToken();
        // } catch (RevokedTokenException $ex) {
        //     throw RevokedTokenException::revokedToken();
        // } catch (CustomException $ex) {
        //     throw CustomException::internalException();
        // }
        catch (ApiLoginException $ex) {
            return (new ApiResponserService)
                ->errorResponse(message: $ex->getMessage(), code: 422);
        } catch (Exception $ex) {
            throw CustomException::internalException($ex->getMessage());
        }
    }
}
