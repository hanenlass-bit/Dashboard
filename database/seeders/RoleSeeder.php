<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'managing_director']);
        Role::firstOrCreate(['name' => 'developer']);
        Role::firstOrCreate(['name' => 'project_manager']);
        Role::firstOrCreate(['name' => 'viewer']);
    }
}