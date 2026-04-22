<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Crée un utilisateur administrateur par défaut.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@minierp.local'],
            [
                'name'     => 'Administrateur',
                'password' => Hash::make('admin123'),
                'role'     => 'ADMIN',
            ]
        );

        $this->command->info('✔  Compte admin créé : admin@minierp.local / admin123');
    }
}
