<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function quizCompleted(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'user_id' => ['required', 'integer'],
            'quiz_id' => ['required', 'integer'],
            'score'   => ['required', 'numeric'],
        ]);

        Log::info('Webhook quiz-completed reçu', $payload);

        return response()->json(['message' => 'Webhook traité.']);
    }

    public function moduleEnrolled(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'user_id'   => ['required', 'integer'],
            'module_id' => ['required', 'integer'],
        ]);

        Log::info('Webhook module-enrolled reçu', $payload);

        return response()->json(['message' => 'Webhook traité.']);
    }
}
