<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function stats(Request $request): JsonResponse
    {
        $user = $request->user();

        $completedModules = Enrollment::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $passedQuizzes = QuizAttempt::where('user_id', $user->id)
            ->where('passed', true)
            ->count();

        $averageScore = QuizAttempt::where('user_id', $user->id)->avg('score');

        $monthlyProgress = QuizAttempt::where('user_id', $user->id)
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%b') as month"),
                DB::raw('AVG(score) as score')
            )
            ->groupBy('month')
            ->orderBy(DB::raw('MIN(created_at)'))
            ->limit(6)
            ->get();

        return response()->json([
            'completedModules' => $completedModules,
            'passedQuizzes'    => $passedQuizzes,
            'averageScore'     => round((float) $averageScore, 1),
            'monthlyProgress'  => $monthlyProgress,
        ]);
    }
}
