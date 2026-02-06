<?php

declare(strict_types=1);

namespace App\Contracts\Role;

use App\Contracts\DefaultRepositoryInterface;

interface RoleRepositoryInterface extends DefaultRepositoryInterface
{
    public function getAllPermissions();
}
