<?php
declare(strict_types=1);

use App\Http\Controllers\WebhookController;

Route::post('webhook/image_embedding_success', [WebhookController::class, 'handle']);
