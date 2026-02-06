<?php

declare(strict_types=1);

namespace App\Actions\Auth\ApiLogin;

use App\Actions\Auth\GenerateUserAuthTokenAction;
use App\Exceptions\Api\Auth\ApiLoginException;
use App\Exceptions\CustomException;
use App\Repositories\ApiAuth\UserEmailAuthRepository;
use Exception;
use Hash;
use SensitiveParameter;

class EmailLoginApiAction
{
    public function __construct(
        private GenerateUserAuthTokenAction $generateUserAuthTokenAction
    ) {}

    public function execute(string $email, #[SensitiveParameter] string $password)
    {
        try {
            $user = app(UserEmailAuthRepository::class)->getUserFromEmail($email);

            // Check Password
            if (! $user || ! Hash::check($password, $user->password)) {
                throw ApiLoginException::invalidPassword();
            }

            return $this->generateUserAuthTokenAction->generateFromEmail($email);
        } catch (ApiLoginException $ex) {
            throw ApiLoginException::invalidPassword();
        } catch (Exception $ex) {
            throw CustomException::internalException();
        }
    }
}
