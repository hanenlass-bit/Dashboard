<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Rollen erstellen
        $this->call([
            RoleSeeder::class,
        ]);

        // Deinen echten User holen oder erstellen
        $user = User::firstOrCreate(
            ['email' => 'h.lassoued@zwei14.de'],
            [
                'name' => 'Hanen Lassoued',
                'password' => bcrypt('password'),
            ]
        );

        // Admin Rolle zuweisen
        $user->assignRole('admin');
    }
}