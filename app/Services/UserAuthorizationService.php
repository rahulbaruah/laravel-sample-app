<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\ApiAuth\AuthUserPersonalAccessTokenInterface;
use App\Contracts\Permission\PermissionRepositoryInterface;
use App\Exceptions\AuthExceptions\InvalidTokenException;
use App\Models\User;

class UserAuthorizationService
{
    /* public function __construct(private AuthUserPersonalAccessTokenInterface $authUserPersonalAccessToken)
    {
    }

    public function getAuthUserFromToken(string $hashedToken)
    {
        $user = $this->authUserPersonalAccessToken->getUserTokenable($hashedToken);

        if ($user) {
            return [
                'name' => $user->name,
                'user_permissions' => $this->getAuthorizations($user),
            ];
        }

        throw InvalidTokenException::invalidToken();
    } */

    public function getAuthorizations(User $user): array
    {
        $authorizations = [];

        $permissions = app(PermissionRepositoryInterface::class)->getAllPermissionNames();
        foreach ($permissions as $permission) {
            $authorizations[$permission] = $user->can($permission);
        }

        return $authorizations;
    }
}
