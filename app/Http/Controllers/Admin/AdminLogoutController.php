<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AdminLogoutController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        // request()->session()->flush();
        // auth()->logout();

        // return redirect()->route('admin.login.show');
    }
}
