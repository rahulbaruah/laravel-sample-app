<?php

declare(strict_types=1);

namespace App\Enums;

enum FeaturedListPageTypeEnum: string
{
    case HomePage = 'home_page';
    case CategoryPage = 'category_page';
}
