<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Crée un compte administrateur par défaut.
 *
 * Identifiants de connexion :
 *   Email    : admin@portfolio.test
 *   Mot de passe : password
 *
 * ⚠️ Changer ces valeurs avant la mise en production !
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@portfolio.test'],
            [
                'name'     => 'Administrateur',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        $this->command->info('✓ Compte admin créé : admin@portfolio.test / password');
    }
}
