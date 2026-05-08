<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermSeeder extends Seeder
{
    /**
     * Creates the required system roles and permissions
     * @return void
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $admin = Role::create(['name' => 'admin']);
        $seller = Role::create(['name' => 'seller']);
        $buyer = Role::create(['name' => 'buyer']);

        $manage = Permission::create(['name' => 'manage-site']);
        $sell = Permission::create(['name' => 'sell-item']);
        $buy = Permission::create(['name' => 'buy-item']);

        $admin->givePermissionTo($manage, $sell, $buy);
        $seller->givePermissionTo($sell, $buy);
        $buyer->givePermissionTo($buy);
    }
}
