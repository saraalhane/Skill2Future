<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index(): JsonResponse
    {
        $modules = Module::where('is_published', true)
            ->with('instructor:id,name')
            ->latest()
            ->paginate(12);

        return response()->json($modules);
    }

    public function show(Module $module): JsonResponse
    {
        $module->load('instructor:id,name', 'quizzes');

        return response()->json($module);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'content'          => ['nullable', 'string'],
            'level'            => ['required', 'in:beginner,intermediate,advanced'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
        ]);

        $module = Module::create([
            ...$validated,
            'instructor_id' => $request->user()->id,
        ]);

        return response()->json($module, 201);
    }

    public function update(Request $request, Module $module): JsonResponse
    {
        $validated = $request->validate([
            'title'            => ['sometimes', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'content'          => ['nullable', 'string'],
            'level'            => ['sometimes', 'in:beginner,intermediate,advanced'],
            'duration_minutes' => ['sometimes', 'integer', 'min:1'],
            'is_published'     => ['sometimes', 'boolean'],
        ]);

        $module->update($validated);

        return response()->json($module);
    }

    public function destroy(Module $module): JsonResponse
    {
        $module->delete();

        return response()->json(null, 204);
    }

    public function enroll(Request $request, Module $module): JsonResponse
    {
        $enrollment = $module->enrollments()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['status' => 'enrolled', 'enrolled_at' => now()]
        );

        return response()->json($enrollment, 201);
    }
}
