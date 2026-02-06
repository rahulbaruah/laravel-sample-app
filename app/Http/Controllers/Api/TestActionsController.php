<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ApiResponserService;
use Illuminate\Support\Facades\DB;

class TestActionsController extends Controller
{
    public function clearTestUser()
    {
        DB::table('users')
            ->where('name', 'PlaywrightTestUser')
            ->delete();

        return ApiResponserService::successResponse(message: 'Test user cleared successfully.');
    }
}
