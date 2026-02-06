<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Actions\Auth\GenerateUserAuthTokenAction;
use App\Contracts\User\UserRepositoryInterface;
use App\DTO\UserDTO;
use App\Events\UserRegistered;
use App\Exceptions\Api\Auth\ApiLoginException;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ApiRegisterRequest;
use App\Services\ApiResponserService;
use Exception;

class ApiRegisterController extends Controller
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiRegisterRequest $request)
    {
        $validated = $request->validated();

        // if ($this->authCheckRepository->checkPhoneExists($validated['phone'])) {
        //     return (new ApiResponserService)
        //         ->errorResponse(message: __('Phone number already exist. Please try to login or use a different phone number.'), code: 422);
        // } elseif ($this->authCheckRepository->checkEmailExists($validated['email'])) {
        //     return (new ApiResponserService)
        //         ->errorResponse(message: __('Email already exist. Please try to login or use a different email.'), code: 422);
        // }

        try {
            /*if (app(PhoneOtpTokenCheckAction::class)->execute($validated['token'], $validated['phone'])) {
                unset($validated['token']);
            }*/

            // $validated['role'] = RolesEnum::CUSTOMER_SIMPLE->value;

            $user = $this->userRepository->store(new UserDTO($validated));

            if ($user) {
                event(new UserRegistered($user));
            }

            // (new EmailOtpService)->sendOtp($validated['email']);

            $data = [
                'auth_token' => app(GenerateUserAuthTokenAction::class)
                    ->generateFromEmail($validated['email']),
            ];

            return (new ApiResponserService)
                ->successResponse($data, __('Registration successful. Please check your email to verify.'));
        }
        // catch (InvalidTokenException $ex) {
        //     throw InvalidTokenException::invalidToken();
        // } catch (RevokedTokenException $ex) {
        //     throw RevokedTokenException::revokedToken();
        // }
        catch (ApiLoginException $ex) {
            return (new ApiResponserService)
                ->errorResponse(message: $ex->getMessage());
        } catch (Exception $ex) {
            throw CustomException::internalException($ex->getMessage());
        }
    }
}
