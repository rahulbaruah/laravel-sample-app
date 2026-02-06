<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Services\ApiResponserService;
use Exception;
use Illuminate\Http\Request;

class ApiLogoutController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        try {
            /** @disregard */
            $request->user()->currentAccessToken()->delete();

            return (new ApiResponserService)
                ->successResponse(message: __('Logout successful.'));
        } catch (Exception $ex) {
            throw CustomException::internalException($ex->getMessage());
        }
    }
}
