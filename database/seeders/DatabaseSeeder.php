<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $userRole = Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'web',
        ]);


        $user2 = User::updateOrCreate(
            ['email' => 'admin@smk4tsm.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        $user2->syncRoles([$adminRole]);

        $user1 = User::updateOrCreate(
            ['email' => 'user@smk4tsm.test'],
            [
                'name' => 'User',
                'password' => Hash::make('password'),
            ]
        );

        $user1->syncRoles([$userRole]);
    }
}
