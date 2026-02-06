<?php

declare(strict_types=1);

namespace App\Actions\Auth\ApiRegister;

use App\Exceptions\AuthExceptions\InvalidTokenException;
use App\Exceptions\AuthExceptions\RevokedTokenException;
use App\Exceptions\CustomException;
use Exception;
use SensitiveParameter;

class PhoneOtpTokenCheckAction
{
    // TODO: Add type hint for $authTokenAction (Previousle FirebaseAdminAction)
    public function __construct(private $authTokenAction)
    {
    }

    public function execute(#[SensitiveParameter] string $idTokenString, string $phone): bool
    {
        try {
            $tokenPhone = $this->authTokenAction->execute($idTokenString);
        } catch (InvalidTokenException $ex) {
            throw InvalidTokenException::invalidToken();
        } catch (RevokedTokenException $ex) {
            throw RevokedTokenException::revokedToken();
        } catch (Exception $ex) {
            throw CustomException::internalException();
        }

        // TODO: Log with different phone numbers
        // \Log::debug('tokenPhone: '.$tokenPhone);
        // \Log::debug('phone: '.$phone);

        return $tokenPhone === $phone;

        /* if ($userPhone) {
            $user = User::where('phone', $userPhone)
                            ->select('id', 'name')
                            ->first();

            if ($user) {
                // Revoke all tokens...
                $user->tokens()->delete();

                $userAccessToken = $user->createToken('web-app')->plainTextToken;

                return $userAccessToken;
            } else {
                throw ApiLoginException::invalidPhone();
            }
        } */
    }
}
