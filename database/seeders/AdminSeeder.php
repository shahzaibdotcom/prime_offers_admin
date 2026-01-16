<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create all necessary permissions
        $perms = [
            'Manage Offers',
            'Manage Companies',
            'Manage Users',
            'Manage Admins',
            'Manage Roles',
            'Manage Permissions',
            'Manage Categories',
            'Manage Cards',
            'Manage Banks',
            'Manage Home Sections',
            'Manage Config'
        ];

        foreach ($perms as $p) {
            Permission::updateOrCreate(
                ['slug' => Str::slug($p)],
                ['name' => $p]
            );
        }

        // 2. Create Super Admin Role
        $superRole = Role::updateOrCreate(
            ['slug' => 'super-admin'],
            ['name' => 'Super Admin']
        );
        $superRole->permissions()->sync(Permission::all());

        // 3. Create Company Admin Role (for testing)
        $companyRole = Role::updateOrCreate(
            ['slug' => 'company-admin'],
            ['name' => 'Company Admin']
        );
        $companyRole->permissions()->sync(
            Permission::whereIn('slug', ['manage-offers'])->pluck('id')
        );

        // 4. Create default Super Admin User
        Admin::where('email', 'admin@admin.com')->delete();
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role_id' => $superRole->id
        ]);

        echo "Admin seeded: admin@admin.com / password\n";
    }
}
