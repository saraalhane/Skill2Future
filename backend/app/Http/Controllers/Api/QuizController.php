<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Quiz::where('is_published', true)->with('module:id,title')->get());
    }

    public function show(Quiz $quiz): JsonResponse
    {
        $quiz->load(['questions' => fn ($q) => $q->orderBy('order')->select([
            'id', 'quiz_id', 'content', 'type', 'options', 'points', 'order',
        ])]);

        return response()->json($quiz);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'module_id'          => ['required', 'exists:modules,id'],
            'title'              => ['required', 'string', 'max:255'],
            'description'        => ['nullable', 'string'],
            'passing_score'      => ['required', 'integer', 'min:1', 'max:100'],
            'time_limit_minutes' => ['nullable', 'integer', 'min:1'],
        ]);

        return response()->json(Quiz::create($validated), 201);
    }

    public function update(Request $request, Quiz $quiz): JsonResponse
    {
        $quiz->update($request->validate([
            'title'              => ['sometimes', 'string', 'max:255'],
            'passing_score'      => ['sometimes', 'integer', 'min:1', 'max:100'],
            'time_limit_minutes' => ['nullable', 'integer', 'min:1'],
            'is_published'       => ['sometimes', 'boolean'],
        ]));

        return response()->json($quiz);
    }

    public function destroy(Quiz $quiz): JsonResponse
    {
        $quiz->delete();

        return response()->json(null, 204);
    }

    public function submit(Request $request, Quiz $quiz): JsonResponse
    {
        $request->validate([
            'answers'    => ['required', 'array'],
            'started_at' => ['required', 'date'],
        ]);

        $questions = $quiz->questions()->get();
        $totalPoints = $questions->sum('points');
        $earnedPoints = 0;

        foreach ($questions as $question) {
            $submitted = $request->answers[$question->id] ?? null;
            if ($submitted !== null && $submitted == $question->correct_answer) {
                $earnedPoints += $question->points;
            }
        }

        $score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 1) : 0;
        $passed = $score >= $quiz->passing_score;

        $attempt = QuizAttempt::create([
            'user_id'      => $request->user()->id,
            'quiz_id'      => $quiz->id,
            'score'        => $score,
            'passed'       => $passed,
            'answers'      => $request->answers,
            'started_at'   => $request->started_at,
            'completed_at' => now(),
        ]);

        return response()->json($attempt, 201);
    }

    public function results(Request $request, Quiz $quiz): JsonResponse
    {
        $attempts = QuizAttempt::where('user_id', $request->user()->id)
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->get();

        return response()->json($attempts);
    }
}
