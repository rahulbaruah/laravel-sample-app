<?php
declare(strict_types=1);

namespace App\Enums;

enum CategoryImageTypeEnum: string
{
    case Main = 'main';
    case Banner = 'banner';
    case Menu = 'menu';

    public function label()
    {
        return match ($this) {
            self::Main => 'Main',
            self::Banner => 'Banner',
            self::Menu => 'Menu',
        };
    }
}
