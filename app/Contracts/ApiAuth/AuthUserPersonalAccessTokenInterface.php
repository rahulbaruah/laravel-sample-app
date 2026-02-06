<?php

declare(strict_types=1);

namespace App\Contracts\ApiAuth;

use App\Models\User;

interface AuthUserPersonalAccessTokenInterface
{
    public function getUserTokenable(string $hashedToken): User;
}
