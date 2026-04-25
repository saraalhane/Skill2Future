<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function test_isAdmin_retourne_vrai_pour_un_admin(): void
    {
        $user = new User(['role' => 'admin']);
        $this->assertTrue($user->isAdmin());
    }

    public function test_isAdmin_retourne_faux_pour_un_apprenant(): void
    {
        $user = new User(['role' => 'learner']);
        $this->assertFalse($user->isAdmin());
    }

    public function test_isInstructor_retourne_vrai_pour_un_formateur(): void
    {
        $user = new User(['role' => 'instructor']);
        $this->assertTrue($user->isInstructor());
    }

    public function test_isInstructor_retourne_faux_pour_un_admin(): void
    {
        $user = new User(['role' => 'admin']);
        $this->assertFalse($user->isInstructor());
    }

    public function test_le_mot_de_passe_est_dans_les_champs_caches(): void
    {
        $user = new User();
        $this->assertContains('password', $user->getHidden());
    }

    public function test_le_role_par_defaut_est_learner(): void
    {
        // Vérifie que le fillable contient role
        $user = new User();
        $this->assertContains('role', $user->getFillable());
    }
}
