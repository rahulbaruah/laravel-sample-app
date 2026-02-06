<?php
declare(strict_types=1);

namespace App\Enums;

enum ScreenSizeEnum: string
{
    case Xxs = 'xxs'; // 76
    case Xs = 'xs'; // 168
    case Sm = 'sm'; // 193
    case Md = 'md'; // 238
    case Lg = 'lg'; // 293
    case Xl = 'xl'; // 357
    case Xxl = 'xxl'; // 500
    case Full = 'full';
    case Original = 'original';

    public function label()
    {
        return match ($this) {
            self::Xxs => 'Xxs',
            self::Xs => 'Xs',
            self::Sm => 'Sm',
            self::Md => 'Md',
            self::Lg => 'Lg',
            self::Xl => 'Xl',
            self::Xxl => 'Xxl',
            self::Full => 'Full',
            self::Original => 'Original',
        };
    }
}
