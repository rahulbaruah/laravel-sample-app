<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuthUserResource;

class ApiLoggedInUserController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        return new AuthUserResource(request()->user());
    }
}
