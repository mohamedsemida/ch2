<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed permissions and roles first
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);

        // Get roles
        $adminRole = Role::where('name', 'Admin')->first();
        $userRole = Role::where('name', 'User')->first();

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'security_question' => 'What is your mother\'s maiden name?',
            'security_answer' => Hash::make('smith'),
        ]);

        // Create regular users
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role_id' => $userRole->id,
            'security_question' => 'What was the name of your first pet?',
            'security_answer' => Hash::make('fluffy'),
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role_id' => $userRole->id,
            'security_question' => 'What city were you born in?',
            'security_answer' => Hash::make('london'),
        ]);

        User::create([
            'name' => 'Bob Johnson',
            'email' => 'bob@example.com',
            'password' => Hash::make('password'),
            'role_id' => $userRole->id,
            'security_question' => 'What is your favorite book?',
            'security_answer' => Hash::make('1984'),
        ]);

        User::create([
            'name' => 'Alice Williams',
            'email' => 'alice@example.com',
            'password' => Hash::make('password'),
            'role_id' => $userRole->id,
            'security_question' => 'What was your childhood nickname?',
            'security_answer' => Hash::make('ally'),
        ]);
    }
}
