<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // صلاحيات
    Permission::create(['name' => 'create products']);
    Permission::create(['name' => 'edit products']);
    Permission::create(['name' => 'delete products']);
    Permission::create(['name' => 'view products']);

    // أدوار
    $admin = Role::create(['name' => 'admin']);
    $seller = Role::create(['name' => 'seller']);

    // ربط صلاحيات بالأدوار
    $admin->givePermissionTo(Permission::all());
    $seller->givePermissionTo(['create products', 'edit products', 'view products']);
    }
}
