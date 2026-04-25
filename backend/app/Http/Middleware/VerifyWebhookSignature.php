<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyWebhookSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret    = config('app.webhook_secret');
        $signature = $request->header('X-Webhook-Signature');

        if (! $signature || ! $secret) {
            return response()->json(['message' => 'Signature webhook manquante.'], 401);
        }

        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        if (! hash_equals($expected, $signature)) {
            return response()->json(['message' => 'Signature webhook invalide.'], 403);
        }

        return $next($request);
    }
}
