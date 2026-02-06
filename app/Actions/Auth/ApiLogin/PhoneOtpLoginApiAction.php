<?php

declare(strict_types=1);

namespace App\Actions\Auth\ApiLogin;

use App\Actions\Auth\GenerateUserAuthTokenAction;
use App\Exceptions\AuthExceptions\InvalidTokenException;
use App\Exceptions\AuthExceptions\RevokedTokenException;
use App\Exceptions\CustomException;
use Exception;
use SensitiveParameter;

class PhoneOtpLoginApiAction
{
    public function __construct(
        // TODO: Add type hint for $authTokenAction (Previousle FirebaseAdminAction)
        private $authTokenAction,
        private GenerateUserAuthTokenAction $generateUserAuthTokenAction
    ) {
    }

    public function execute(#[SensitiveParameter] string $idTokenString, string $phone): string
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

        if ($tokenPhone === $phone) {
            return $this->generateUserAuthTokenAction->execute($tokenPhone);
        }

        throw InvalidTokenException::invalidToken();
    }
}
