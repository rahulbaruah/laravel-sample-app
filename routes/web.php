<?php
declare(strict_types=1);

use App\Http\Controllers\Api\Order\ApiOrderCheckoutController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return response('');
    // return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Route::get('/test', [ApiOrderCheckoutController::class, 'testViewInvoice']);
});

require __DIR__.'/auth.php';

Route::group(['middleware' => ['auth', 'role:super-admin']], function () {
    Route::name('app-service-test.')->group(base_path('routes/test_routes.php'));
});

Route::name('webhooks.')->group(base_path('routes/webhooks.php'));
