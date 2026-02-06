<?php
declare(strict_types=1);

use App\Http\Controllers\Api\Auth\ApiLoggedInUserController;
use App\Http\Controllers\Api\Auth\ApiLoginCheckPhoneController;
use App\Http\Controllers\Api\Auth\ApiLogoutController;
use App\Http\Controllers\Api\Auth\ApiPhoneLoginController;
use App\Http\Controllers\Api\Auth\ApiPhoneOtpTokenCheckController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::post('product_category_image_upload/{id}', function ($id) {
//     return response()->json($id);
// });

Route::post('login_check_phone', ApiLoginCheckPhoneController::class);
Route::post('otp_check', ApiPhoneOtpTokenCheckController::class);
Route::post('login', ApiPhoneLoginController::class);

Route::name('admin-api.')->middleware('auth:sanctum')->group(function () {
    Route::post('logout', ApiLogoutController::class);

    Route::get('auth_user', ApiLoggedInUserController::class);

    Route::name('users.')->group(base_path('routes/AdminApi/users.php'));

    Route::name('permissions.')->group(base_path('routes/AdminApi/permissions.php'));

    Route::name('roles.')->group(base_path('routes/AdminApi/roles.php'));

    Route::name('product_categories.')->group(base_path('routes/AdminApi/ProductCategory/product_categories.php'));
    Route::name('product_category_images.')
        ->group(base_path('routes/AdminApi/ProductCategory/product_category_images.php'));

    Route::name('settings.')->group(base_path('routes/AdminApi/settings.php'));

    Route::name('products.')->group(base_path('routes/AdminApi/Product/products.php'));

    Route::name('orders.')->group(base_path('routes/AdminApi/Order/orders.php'));

    Route::name('contactus.')->group(base_path('routes/AdminApi/ContactUs/contactus.php'));

    Route::name('featured_lists.')->group(base_path('routes/AdminApi/featured_lists.php'));

    Route::name('similar_products.')->group(base_path('routes/AdminApi/similar_products.php'));
});
