<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        if ($this->verifySignature($request)) {
            // Process the webhook data
            // TODO - Implement actual processing logic here, e.g. dispatch a job to handle the webhook asynchronously
            dispatch(new \App\Jobs\ProcessWebhookJob);

            // Log::info('Valid webhook request');
            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 401);
    }

    protected function verifySignature(Request $request): bool
    {
        $signature = $request->header('X-Signature');
        $payload = json_encode($request->all());
        $secret = config('settings.webhook_secret');

        if (! $signature || ! $payload || ! $secret) {
            return false;
        }

        $computedSignature = hash_hmac('sha256', $payload, $secret);

        return hash_equals($signature, $computedSignature);
    }
}
