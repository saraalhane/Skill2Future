<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_utilisateur_peut_sinscrire_avec_des_donnees_valides(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name'                  => 'Utilisateur Test',
            'email'                 => 'test@exemple.com',
            'password'              => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['user', 'token'])
                 ->assertJsonPath('user.email', 'test@exemple.com');

        $this->assertDatabaseHas('users', ['email' => 'test@exemple.com']);
    }

    public function test_linscription_echoue_avec_un_email_deja_utilise(): void
    {
        User::factory()->create(['email' => 'existant@exemple.com']);

        $response = $this->postJson('/api/auth/register', [
            'name'                  => 'Autre Utilisateur',
            'email'                 => 'existant@exemple.com',
            'password'              => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['email']);
    }

    public function test_un_utilisateur_peut_se_connecter_avec_des_identifiants_valides(): void
    {
        User::factory()->create([
            'email'    => 'connexion@exemple.com',
            'password' => bcrypt('motdepasse123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email'    => 'connexion@exemple.com',
            'password' => 'motdepasse123',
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

        $response = $this->postJson('/api/auth/login', [
            'email'    => 'user@exemple.com',
            'password' => 'mauvais_mot_de_passe',
        ]);

        $response->assertStatus(422);
    }

    public function test_un_utilisateur_authentifie_peut_se_deconnecter(): void
    {
        $user  = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
                         ->postJson('/api/auth/logout');

        $response->assertOk()
                 ->assertJsonPath('message', 'Déconnexion réussie.');
    }

    public function test_une_requete_non_authentifiee_retourne_401(): void
    {
        $this->getJson('/api/auth/me')->assertUnauthorized();
    }
}
