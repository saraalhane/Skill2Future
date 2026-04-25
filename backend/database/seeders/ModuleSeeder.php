<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $instructor = User::where('role', 'instructor')->first()
            ?? User::factory()->instructor()->create();

        $modules = [
            ['title' => 'Introduction à PHP', 'level' => 'beginner', 'duration_minutes' => 120],
            ['title' => 'Laravel — Les fondamentaux', 'level' => 'beginner', 'duration_minutes' => 240],
            ['title' => 'API REST avec Laravel', 'level' => 'intermediate', 'duration_minutes' => 300],
            ['title' => 'React.js — Démarrage rapide', 'level' => 'beginner', 'duration_minutes' => 180],
            ['title' => 'TypeScript avancé', 'level' => 'advanced', 'duration_minutes' => 360],
            ['title' => 'Gestion d\'état avec Zustand', 'level' => 'intermediate', 'duration_minutes' => 150],
        ];

        foreach ($modules as $data) {
            Module::create([
                ...$data,
                'instructor_id' => $instructor->id,
                'description'   => "Module de formation : {$data['title']}",
                'content'       => "Contenu détaillé du module {$data['title']}.",
                'is_published'  => true,
            ]);
        }
    }
}
