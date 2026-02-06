<?php
declare(strict_types=1);

namespace App\Enums;

enum RolesEnum: string
{
    case SUPER_ADMIN = 'super-admin';
    case ADMIN = 'admin';
    case CUSTOMER_SIMPLE = 'customer-simple';
    case DATA_ENTRY = 'data-entry';
}
