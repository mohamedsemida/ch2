<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // User Management Permissions
            [
                'name' => 'view_users',
                'description' => 'View all users',
                'category' => 'User Management',
            ],
            [
                'name' => 'view_own_profile',
                'description' => 'View own profile',
                'category' => 'User Management',
            ],
            [
                'name' => 'edit_own_profile',
                'description' => 'Edit own profile information',
                'category' => 'User Management',
            ],
            [
                'name' => 'edit_users',
                'description' => 'Edit user information',
                'category' => 'User Management',
            ],
            [
                'name' => 'delete_users',
                'description' => 'Delete users',
                'category' => 'User Management',
            ],
            [
                'name' => 'change_any_password',
                'description' => 'Change any user password',
                'category' => 'User Management',
            ],

            // Role Management Permissions
            [
                'name' => 'view_roles',
                'description' => 'View all roles',
                'category' => 'Role Management',
            ],
            [
                'name' => 'create_roles',
                'description' => 'Create new roles',
                'category' => 'Role Management',
            ],
            [
                'name' => 'edit_roles',
                'description' => 'Edit existing roles',
                'category' => 'Role Management',
            ],
            [
                'name' => 'delete_roles',
                'description' => 'Delete roles',
                'category' => 'Role Management',
            ],

            // Permission Management Permissions
            [
                'name' => 'view_permissions',
                'description' => 'View all permissions',
                'category' => 'Permission Management',
            ],
            [
                'name' => 'assign_permissions',
                'description' => 'Assign permissions to roles',
                'category' => 'Permission Management',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
    }
}
