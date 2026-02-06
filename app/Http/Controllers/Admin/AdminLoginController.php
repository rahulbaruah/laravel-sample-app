<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;

class AdminLoginController extends Controller
{
    public function __invoke(LoginRequest $request)
    {
        // $credentials = $request->safe()->only('email', 'password');
        // if (auth()->attempt($credentials, ($request->remember ? true : false))) {
        //     return redirect()->intended()
        //         ->withSuccess('Signed in');
        // }

        // return redirect()->route('admin.login.show')->withErrors(['Login details are not valid']);
    }
}
