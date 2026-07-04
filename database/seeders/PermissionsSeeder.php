<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the permissions table.
     */
    public function run(): void
    {
        $permissions = [
            // User Management
            ['name' => 'View Users', 'slug' => 'view_users', 'description' => 'Can view users', 'group' => 'users'],
            ['name' => 'Create User', 'slug' => 'create_user', 'description' => 'Can create new users', 'group' => 'users'],
            ['name' => 'Edit User', 'slug' => 'edit_user', 'description' => 'Can edit user information', 'group' => 'users'],
            ['name' => 'Delete User', 'slug' => 'delete_user', 'description' => 'Can delete users', 'group' => 'users'],

            // Goal Management
            ['name' => 'View Goals', 'slug' => 'view_goals', 'description' => 'Can view goals', 'group' => 'goals'],
            ['name' => 'Create Goal', 'slug' => 'create_goal', 'description' => 'Can create goals', 'group' => 'goals'],
            ['name' => 'Edit Goal', 'slug' => 'edit_goal', 'description' => 'Can edit goals', 'group' => 'goals'],
            ['name' => 'Delete Goal', 'slug' => 'delete_goal', 'description' => 'Can delete goals', 'group' => 'goals'],

            // Coach Management
            ['name' => 'View Coaches', 'slug' => 'view_coaches', 'description' => 'Can view coaches', 'group' => 'coaches'],
            ['name' => 'Create Coach', 'slug' => 'create_coach', 'description' => 'Can create coaches', 'group' => 'coaches'],
            ['name' => 'Edit Coach', 'slug' => 'edit_coach', 'description' => 'Can edit coaches', 'group' => 'coaches'],
            ['name' => 'Delete Coach', 'slug' => 'delete_coach', 'description' => 'Can delete coaches', 'group' => 'coaches'],

            // Subscription Management
            ['name' => 'View Subscriptions', 'slug' => 'view_subscriptions', 'description' => 'Can view subscriptions', 'group' => 'subscriptions'],
            ['name' => 'Create Subscription', 'slug' => 'create_subscription', 'description' => 'Can create subscriptions', 'group' => 'subscriptions'],
            ['name' => 'Edit Subscription', 'slug' => 'edit_subscription', 'description' => 'Can edit subscriptions', 'group' => 'subscriptions'],
            ['name' => 'Delete Subscription', 'slug' => 'delete_subscription', 'description' => 'Can delete subscriptions', 'group' => 'subscriptions'],

            // Reports
            ['name' => 'View Reports', 'slug' => 'view_reports', 'description' => 'Can view reports', 'group' => 'reports'],
            ['name' => 'Export Reports', 'slug' => 'export_reports', 'description' => 'Can export reports', 'group' => 'reports'],

            // Dashboard
            ['name' => 'Access Dashboard', 'slug' => 'access_dashboard', 'description' => 'Can access dashboard', 'group' => 'dashboard'],
        ];

        // Add timestamps
        $permissions = array_map(function ($permission) {
            return array_merge($permission, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }, $permissions);

        DB::table('permissions')->upsert($permissions, ['slug']);

        // Assign permissions to roles
        $this->assignRolePermissions();
    }

    /**
     * Assign permissions to roles
     */
    private function assignRolePermissions(): void
    {
        $permissions = DB::table('permissions')->pluck('id', 'slug');
        $roles = DB::table('roles')->pluck('id', 'name');

        // Admin gets all permissions
        $adminPermissions = array_values($permissions->toArray());
        $this->attachPermissionsToRole($roles['Admin'], $adminPermissions);

        // Trainer permissions
        $trainerPermissions = [
            $permissions['view_goals'],
            $permissions['view_users'],
            $permissions['view_coaches'],
            $permissions['view_subscriptions'],
            $permissions['view_reports'],
            $permissions['access_dashboard'],
        ];
        $this->attachPermissionsToRole($roles['Trainer'], $trainerPermissions);

        // Client permissions
        $clientPermissions = [
            $permissions['view_goals'],
            $permissions['create_goal'],
            $permissions['edit_goal'],
            $permissions['access_dashboard'],
        ];
        $this->attachPermissionsToRole($roles['Client'], $clientPermissions);
    }

    /**
     * Attach permissions to a role
     */
    private function attachPermissionsToRole(int $roleId, array $permissionIds): void
    {
        $rolePermissions = array_map(function ($permissionId) use ($roleId) {
            return [
                'role_id' => $roleId,
                'permission_id' => $permissionId,
            ];
        }, $permissionIds);

        DB::table('role_permission')->upsert(
            $rolePermissions,
            ['role_id', 'permission_id']
        );
    }
}
