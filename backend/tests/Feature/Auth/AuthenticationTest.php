<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    // ─── Inscription ──────────────────────────────────────────────────────────

    public function test_un_utilisateur_peut_sinscrire_avec_des_donnees_valides(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name'                  => 'Sara Alhane',
            'email'                 => 'sara@skill2future.com',
            'password'              => 'Motdepasse@123',
            'password_confirmation' => 'Motdepasse@123',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'user'  => ['id', 'name', 'email', 'role'],
                     'token',
                 ])
                 ->assertJsonPath('user.role', 'learner')
                 ->assertJsonPath('user.email', 'sara@skill2future.com');

        $this->assertDatabaseHas('users', ['email' => 'sara@skill2future.com']);
    }

    public function test_linscription_echoue_si_le_nom_est_absent(): void
    {
        $this->postJson('/api/auth/register', [
            'email'                 => 'test@exemple.com',
            'password'              => 'Motdepasse@123',
            'password_confirmation' => 'Motdepasse@123',
        ])->assertStatus(422)->assertJsonValidationErrors(['name']);
    }

    public function test_linscription_echoue_avec_un_email_invalide(): void
    {
        $this->postJson('/api/auth/register', [
            'name'                  => 'Test',
            'email'                 => 'pas-un-email',
            'password'              => 'Motdepasse@123',
            'password_confirmation' => 'Motdepasse@123',
        ])->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    public function test_linscription_echoue_avec_un_email_deja_utilise(): void
    {
        User::factory()->create(['email' => 'existant@exemple.com']);

        $this->postJson('/api/auth/register', [
            'name'                  => 'Autre',
            'email'                 => 'existant@exemple.com',
            'password'              => 'Motdepasse@123',
            'password_confirmation' => 'Motdepasse@123',
        ])->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    public function test_linscription_echoue_si_les_mots_de_passe_ne_correspondent_pas(): void
    {
        $this->postJson('/api/auth/register', [
            'name'                  => 'Test',
            'email'                 => 'test@exemple.com',
            'password'              => 'Motdepasse@123',
            'password_confirmation' => 'AutreMotDePasse',
        ])->assertStatus(422)->assertJsonValidationErrors(['password']);
    }

    public function test_linscription_echoue_si_le_mot_de_passe_est_trop_court(): void
    {
        $this->postJson('/api/auth/register', [
            'name'                  => 'Test',
            'email'                 => 'test@exemple.com',
            'password'              => 'court',
            'password_confirmation' => 'court',
        ])->assertStatus(422)->assertJsonValidationErrors(['password']);
    }

    // ─── Connexion ────────────────────────────────────────────────────────────

    public function test_un_utilisateur_peut_se_connecter_avec_des_identifiants_valides(): void
    {
        User::factory()->create([
            'email'    => 'connexion@exemple.com',
            'password' => bcrypt('Motdepasse@123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email'    => 'connexion@exemple.com',
            'password' => 'Motdepasse@123',
        ]);

        $response->assertOk()
                 ->assertJsonStructure(['user', 'token']);
    }

    public function test_la_connexion_echoue_avec_un_mauvais_mot_de_passe(): void
    {
        User::factory()->create([
            'email'    => 'user@exemple.com',
            'password' => bcrypt('bon_mot_de_passe'),
        ]);

        $this->postJson('/api/auth/login', [
            'email'    => 'user@exemple.com',
            'password' => 'mauvais_mot_de_passe',
        ])->assertStatus(422);
    }

    public function test_la_connexion_echoue_avec_un_email_inexistant(): void
    {
        $this->postJson('/api/auth/login', [
            'email'    => 'inexistant@exemple.com',
            'password' => 'Motdepasse@123',
        ])->assertStatus(422);
    }

    // ─── Déconnexion & Profil ─────────────────────────────────────────────────

    public function test_un_utilisateur_authentifie_peut_se_deconnecter(): void
    {
        $user  = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
             ->postJson('/api/auth/logout')
             ->assertOk()
             ->assertJsonPath('message', 'Déconnexion réussie.');

        // Le token doit être révoqué
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_un_utilisateur_authentifie_peut_consulter_son_profil(): void
    {
        $user  = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
             ->getJson('/api/auth/me')
             ->assertOk()
             ->assertJsonPath('email', $user->email);
    }

    public function test_une_requete_non_authentifiee_retourne_401(): void
    {
        $this->getJson('/api/auth/me')->assertUnauthorized();
    }

    public function test_un_token_invalide_retourne_401(): void
    {
        $this->withHeader('Authorization', 'Bearer token_invalide')
             ->getJson('/api/auth/me')
             ->assertUnauthorized();
    }
}
