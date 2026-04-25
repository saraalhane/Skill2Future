<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Module\StoreModuleRequest;
use App\Http\Requests\Module\UpdateModuleRequest;
use App\Models\Module;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * Liste paginée des modules publiés avec filtres.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Module::where('is_published', true)
            ->with('instructor:id,name');

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        $modules = $query->latest()->paginate(12);

        return response()->json($modules);
    }

    /**
     * Détail d'un module avec ses quiz.
     */
    public function show(Module $module): JsonResponse
    {
        $module->load('instructor:id,name', 'quizzes:id,module_id,title,passing_score');

        return response()->json($module);
    }

    /**
     * Créer un module (instructeur ou admin uniquement).
     */
    public function store(StoreModuleRequest $request): JsonResponse
    {
        $module = Module::create([
            ...$request->validated(),
            'instructor_id' => $request->user()->id,
        ]);

        return response()->json($module->load('instructor:id,name'), 201);
    }

    /**
     * Mettre à jour un module.
     */
    public function update(UpdateModuleRequest $request, Module $module): JsonResponse
    {
        $module->update($request->validated());

        return response()->json($module->fresh('instructor:id,name'));
    }

    /**
     * Supprimer un module (soft delete).
     */
    public function destroy(Request $request, Module $module): JsonResponse
    {
        if (! $request->user()->isAdmin() && $request->user()->id !== $module->instructor_id) {
            return response()->json(['message' => 'Action non autorisée.'], 403);
        }

        $module->delete();

        return response()->json(null, 204);
    }

    /**
     * Inscrire l'utilisateur courant à un module.
     */
    public function enroll(Request $request, Module $module): JsonResponse
    {
        if (! $module->is_published) {
            return response()->json(['message' => 'Ce module n\'est pas disponible.'], 422);
        }

        $enrollment = $module->enrollments()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['status' => 'enrolled', 'enrolled_at' => now()]
        );

        $statusCode = $enrollment->wasRecentlyCreated ? 201 : 200;

        return response()->json($enrollment, $statusCode);
    }

    /**
     * Modules de l'utilisateur connecté (mes inscriptions).
     */
    public function myModules(Request $request): JsonResponse
    {
        $modules = Module::whereHas('enrollments', fn ($q) => $q->where('user_id', $request->user()->id))
            ->with(['instructor:id,name', 'enrollments' => fn ($q) => $q->where('user_id', $request->user()->id)])
            ->get();

        return response()->json($modules);
    }
}
