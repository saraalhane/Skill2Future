<?php

namespace Tests\Feature\Module;

use App\Models\Module;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleTest extends TestCase
{
    use RefreshDatabase;

    // ─── Lecture ──────────────────────────────────────────────────────────────

    public function test_un_utilisateur_peut_lister_les_modules_publies(): void
    {
        $instructor = User::factory()->instructor()->create();
        Module::factory()->count(3)->create(['instructor_id' => $instructor->id]);
        Module::factory()->draft()->create(['instructor_id' => $instructor->id]);

        $user = User::factory()->create();

        $this->actingAs($user)
             ->getJson('/api/modules')
             ->assertOk()
             ->assertJsonPath('total', 3);
    }

    public function test_les_modules_peuvent_etre_filtres_par_niveau(): void
    {
        $instructor = User::factory()->instructor()->create();
        Module::factory()->beginner()->count(2)->create(['instructor_id' => $instructor->id]);
        Module::factory()->advanced()->create(['instructor_id' => $instructor->id]);

        $user = User::factory()->create();

        $this->actingAs($user)
             ->getJson('/api/modules?level=beginner')
             ->assertOk()
             ->assertJsonPath('total', 2);
    }

    public function test_un_utilisateur_peut_voir_le_detail_dun_module(): void
    {
        $instructor = User::factory()->instructor()->create();
        $module = Module::factory()->create(['instructor_id' => $instructor->id]);

        $user = User::factory()->create();

        $this->actingAs($user)
             ->getJson("/api/modules/{$module->id}")
             ->assertOk()
             ->assertJsonPath('id', $module->id)
             ->assertJsonStructure(['id', 'title', 'level', 'instructor', 'quizzes']);
    }

    // ─── Création ─────────────────────────────────────────────────────────────

    public function test_un_instructeur_peut_creer_un_module(): void
    {
        $instructor = User::factory()->instructor()->create();

        $response = $this->actingAs($instructor)
             ->postJson('/api/modules', [
                 'title'            => 'Introduction à Laravel',
                 'description'      => 'Un module pour débutants.',
                 'level'            => 'beginner',
                 'duration_minutes' => 120,
             ]);

        $response->assertStatus(201)
                 ->assertJsonPath('title', 'Introduction à Laravel')
                 ->assertJsonPath('instructor_id', $instructor->id);

        $this->assertDatabaseHas('modules', ['title' => 'Introduction à Laravel']);
    }

    public function test_un_apprenant_ne_peut_pas_creer_un_module(): void
    {
        $learner = User::factory()->create(['role' => 'learner']);

        $this->actingAs($learner)
             ->postJson('/api/modules', [
                 'title'            => 'Module interdit',
                 'level'            => 'beginner',
                 'duration_minutes' => 60,
             ])
             ->assertStatus(403);
    }

    public function test_la_creation_echoue_sans_titre(): void
    {
        $instructor = User::factory()->instructor()->create();

        $this->actingAs($instructor)
             ->postJson('/api/modules', [
                 'level'            => 'beginner',
                 'duration_minutes' => 60,
             ])
             ->assertStatus(422)
             ->assertJsonValidationErrors(['title']);
    }

    // ─── Mise à jour ──────────────────────────────────────────────────────────

    public function test_un_instructeur_peut_modifier_son_module(): void
    {
        $instructor = User::factory()->instructor()->create();
        $module = Module::factory()->create(['instructor_id' => $instructor->id]);

        $this->actingAs($instructor)
             ->putJson("/api/modules/{$module->id}", ['title' => 'Titre modifié'])
             ->assertOk()
             ->assertJsonPath('title', 'Titre modifié');
    }

    public function test_un_instructeur_ne_peut_pas_modifier_le_module_dun_autre(): void
    {
        $instructor1 = User::factory()->instructor()->create();
        $instructor2 = User::factory()->instructor()->create();
        $module = Module::factory()->create(['instructor_id' => $instructor1->id]);

        $this->actingAs($instructor2)
             ->putJson("/api/modules/{$module->id}", ['title' => 'Tentative'])
             ->assertStatus(403);
    }

    // ─── Suppression ──────────────────────────────────────────────────────────

    public function test_un_instructeur_peut_supprimer_son_module(): void
    {
        $instructor = User::factory()->instructor()->create();
        $module = Module::factory()->create(['instructor_id' => $instructor->id]);

        $this->actingAs($instructor)
             ->deleteJson("/api/modules/{$module->id}")
             ->assertStatus(204);

        $this->assertSoftDeleted('modules', ['id' => $module->id]);
    }

    // ─── Inscription ──────────────────────────────────────────────────────────

    public function test_un_apprenant_peut_sinscrire_a_un_module(): void
    {
        $instructor = User::factory()->instructor()->create();
        $module = Module::factory()->create(['instructor_id' => $instructor->id]);
        $learner = User::factory()->create();

        $this->actingAs($learner)
             ->postJson("/api/modules/{$module->id}/enroll")
             ->assertStatus(201)
             ->assertJsonPath('status', 'enrolled');

        $this->assertDatabaseHas('enrollments', [
            'user_id'   => $learner->id,
            'module_id' => $module->id,
        ]);
    }

    public function test_une_double_inscription_retourne_200(): void
    {
        $instructor = User::factory()->instructor()->create();
        $module = Module::factory()->create(['instructor_id' => $instructor->id]);
        $learner = User::factory()->create();

        $this->actingAs($learner)->postJson("/api/modules/{$module->id}/enroll");
        $this->actingAs($learner)->postJson("/api/modules/{$module->id}/enroll")
             ->assertStatus(200);
    }

    public function test_inscription_impossible_sur_module_non_publie(): void
    {
        $instructor = User::factory()->instructor()->create();
        $module = Module::factory()->draft()->create(['instructor_id' => $instructor->id]);
        $learner = User::factory()->create();

        $this->actingAs($learner)
             ->postJson("/api/modules/{$module->id}/enroll")
             ->assertStatus(422);
    }

    public function test_un_utilisateur_peut_voir_ses_modules(): void
    {
        $instructor = User::factory()->instructor()->create();
        $module = Module::factory()->create(['instructor_id' => $instructor->id]);
        $learner = User::factory()->create();

        $module->enrollments()->create([
            'user_id'     => $learner->id,
            'status'      => 'enrolled',
            'enrolled_at' => now(),
        ]);

        $this->actingAs($learner)
             ->getJson('/api/my-modules')
             ->assertOk()
             ->assertJsonCount(1);
    }
}
