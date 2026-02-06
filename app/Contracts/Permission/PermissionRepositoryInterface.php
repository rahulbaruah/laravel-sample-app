<?php

declare(strict_types=1);

namespace App\Contracts\Permission;

use App\Contracts\DefaultRepositoryInterface;

interface PermissionRepositoryInterface extends DefaultRepositoryInterface
{
    public function getAllPermissionNames();
}
