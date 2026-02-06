<?php

declare(strict_types=1);

namespace App\Actions\Auth\ApiLogin;

use App\Actions\Auth\GenerateUserAuthTokenAction;
use App\Exceptions\Api\Auth\ApiLoginException;
use SensitiveParameter;

class PasswordLoginApiAction
{
    public function __construct(private GenerateUserAuthTokenAction $generateUserAuthTokenAction) {}

    public function execute(string $phone, #[SensitiveParameter] string $password): string
    {
        if (auth('web')->attempt(['phone' => $phone, 'password' => $password])) {
            return $this->generateUserAuthTokenAction->execute($phone);
        }

        throw ApiLoginException::invalidPassword();
    }
}
