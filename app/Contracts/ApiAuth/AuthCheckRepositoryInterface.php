<?php

declare(strict_types=1);

namespace App\Contracts\ApiAuth;

interface AuthCheckRepositoryInterface
{
    public function checkPhoneExists(string $phone): bool;

    public function checkEmailExists(string $email): bool;

    public function getUserFromPhone(string $phone);

    public function getUserFromEmail(string $email);
}
