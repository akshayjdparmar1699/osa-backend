<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = ['Owner', 'Partner'];

        //create Role
        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role], ['name' => $role]);
        }
        // reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        //array of all permissions
        $permissions = [
            'dashboard-list' => 'Show Dashboard',

            'customer-list' => 'Show Customer List',
            'customer-add' => 'Add New Customer',
            'customer-view' => 'Show Customer Detail',
            'customer-edit' => 'Edit Customer Detail',
            'customer-status' => 'Change Status of Customer',

            'setting-list' => 'Show Settings',
            'setting-edit' => 'Edit Setting',

            'user-list' => 'Show Users List',
            'user-add' => 'Add New User',
            'user-edit' => 'Edit User Detail',
            'user-delete' => 'Delete User',
            'user-status' => 'Change Status of User',

            'role-list' => 'Show Roles List',
            'role-add' => 'Add New Role',
            'role-permissionEdit' => 'Show Permissions For Role',
            'role-delete' => 'Delete Attendance Record',

            'activity-list' => 'Show Activity List',
        ];

        // create permissions
        foreach ($permissions as $key => $value) {
            Permission::updateOrCreate(
                ['name' => $key],
                [
                    'name' => $key,
                    'title' => $value
                ]
            );
        }

        //array of permissions given to Role : Admin
        $adminRolePermissions = [
            'dashboard-list' => 'Show Dashboard',

            'customer-list' => 'Show Customer List',
            'customer-add' => 'Add New Customer',
            'customer-view' => 'Show Customer Detail',
            'customer-edit' => 'Edit Customer Detail',
            'customer-status' => 'Change Status of Customer',

        ];

        $adminRole = Role::where('name', 'Partner')->first();
        foreach ($adminRolePermissions as $key => $value) {
            $adminRole->givePermissionTo($key);
        }

        $ownerRole = Role::where('name', 'Owner')->first();
        // Give all permissions to Owner
        $ownerRole->syncPermissions(Permission::all());
    }
}
