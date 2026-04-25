<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Administrateur
        User::factory()->admin()->create([
            'name'     => 'Admin Skill2Future',
            'email'    => 'admin@skill2future.com',
            'password' => Hash::make('Admin@12345'),
        ]);

        // Formateur
        User::factory()->instructor()->create([
            'name'     => 'Formateur Demo',
            'email'    => 'formateur@skill2future.com',
            'password' => Hash::make('Formateur@12345'),
        ]);

        // Apprenants de test
        User::factory(10)->create();

        // Modules
        $this->call(ModuleSeeder::class);
    }
}
