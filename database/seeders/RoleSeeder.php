<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin Role with all permissions
        $adminRole = Role::create([
            'name' => 'Admin',
            'description' => 'Administrator with full access to all features',
        ]);

        // Give admin all permissions
        $allPermissions = Permission::all();
        $adminRole->permissions()->attach($allPermissions);

        // Create Employee Role
        $employeeRole = Role::create([
            'name' => 'Employee',
            'description' => 'Employee who can view and edit user general information',
        ]);

        // Give employee specific permissions
        $employeePermissions = Permission::whereIn('name', [
            'view_users',
            'view_own_profile',
            'edit_own_profile',
            'edit_users',
        ])->get();
        $employeeRole->permissions()->attach($employeePermissions);

        // Create User Role
        $userRole = Role::create([
            'name' => 'User',
            'description' => 'Regular user with access to own profile only',
        ]);

        // Give user specific permissions
        $userPermissions = Permission::whereIn('name', [
            'view_own_profile',
            'edit_own_profile',
        ])->get();
        $userRole->permissions()->attach($userPermissions);
    }
}
