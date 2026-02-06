<?php

declare(strict_types=1);

namespace App\Contracts\User;

use App\Contracts\DefaultRepositoryInterface;
use App\Models\User;

interface UserRepositoryInterface extends DefaultRepositoryInterface
{
    public function store(object $dto): ?User;

    public function getAllRoles();

    public function storeOauth($userId, $oauthProvider);
}
