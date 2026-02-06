<?php

declare(strict_types=1);

namespace App\Traits;

use function is_array;

trait AddsToast
{
    protected function addToast(string $message, string $type = 'warning', bool $alwaysShow = false)
    {
        // $toast = [];

        $toast = [
            [
                'message' => $message,
                'type' => $type,
                'alwaysShow' => $alwaysShow,
            ],
        ];

        if (session()->has('toast')) {
            $prevToast = is_array(session()->get('toast')) ? session()->get('toast') : [];
            $toast = array_merge($prevToast, $toast);
        }

        session()->flash('toast', $toast);
    }
}
