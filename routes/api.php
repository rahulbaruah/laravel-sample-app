<?php
declare(strict_types=1);

use App\Http\Controllers\Api\Auth\ApiLogoutController;

// use Illuminate\Support\Facades\Route;

Route::name('api-home.')->group(base_path('routes/AppApi/api_home.php'));

Route::name('api-auth.')->group(base_path('routes/AppApi/Auth/api_auth.php'));

Route::name('api-product-category.')->group(base_path('routes/AppApi/api_product_category.php'));

Route::name('api-product.')->group(base_path('routes/AppApi/api_product.php'));

Route::name('api-similar-products.')->group(base_path('routes/AppApi/api_similar_products.php'));

Route::name('api-featured.')->group(base_path('routes/AppApi/api_featured.php'));

Route::name('api-search.')->group(base_path('routes/AppApi/api_search.php'));

Route::name('api-contactus.')->group(base_path('routes/AppApi/api_contactus.php'));

if (config('app.env') === 'local') {
    Route::name('api-test-actions.')->group(base_path('routes/AppApi/api_test_actions.php'));
}

Route::middleware('auth:sanctum')->group(function () {
    // Route::post('email_login/resetpassword', ApiEmailResetPasswordController::class);

    // Route::post('email_login/verifyemail', ApiEmailVerifyPinController::class);

    Route::post('logout', ApiLogoutController::class)->name('api-logout');

    Route::name('api-cart.')->group(base_path('routes/AppApi/api_cart.php'));

    Route::name('api-checkout.')->group(base_path('routes/AppApi/api_checkout.php'));

    Route::name('api-user_address.')->group(base_path('routes/AppApi/api_user_address.php'));

    Route::prefix('account')->name('api-account.')->group(function () {
        Route::name('profile.')->group(base_path('routes/AppApi/Account/api_account_profile.php'));

        Route::name('address.')->group(base_path('routes/AppApi/Account/api_account_address.php'));

        Route::name('orders.')->group(base_path('routes/AppApi/Account/api_account_orders.php'));

        Route::name('wishlist.')->group(base_path('routes/AppApi/Account/api_account_wishlist.php'));
    });
});
