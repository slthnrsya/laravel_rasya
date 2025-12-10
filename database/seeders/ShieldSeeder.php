<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ShieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define permissions for Users
        $userPermissions = [
            'view_user',
            'create_user',
            'update_user',
            'delete_user',
            'force_delete_user',
            'restore_user',
        ];

        // Define permissions for Products
        $productPermissions = [
            'view_product',
            'create_product',
            'update_product',
            'delete_product',
            'force_delete_product',
            'restore_product',
        ];

        // Define permissions for Categories
        $categoryPermissions = [
            'view_category',
            'create_category',
            'update_category',
            'delete_category',
            'force_delete_category',
            'restore_category',
        ];

        // Define permissions for Images
        $imagePermissions = [
            'view_image',
            'create_image',
            'update_image',
            'delete_image',
            'force_delete_image',
            'restore_image',
        ];

        // Define permissions for Roles
        $rolePermissions = [
            'view_role',
            'create_role',
            'update_role',
            'delete_role',
            'force_delete_role',
            'restore_role',
        ];

        // Merge all permissions
        $allPermissions = array_merge(
            $userPermissions,
            $productPermissions,
            $categoryPermissions,
            $imagePermissions,
            $rolePermissions
        );

        // Create all permissions
        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        // Assign all permissions to super_admin
        $superAdminRole->syncPermissions($allPermissions);

        // Assign specific permissions to admin
        $adminPermissions = array_merge($productPermissions, $categoryPermissions, $imagePermissions);
        $adminRole->syncPermissions($adminPermissions);

        // Assign limited permissions to user
        $userRole->syncPermissions(['view_product', 'view_category', 'view_image']);
    }
}

