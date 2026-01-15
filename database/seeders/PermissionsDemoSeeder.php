<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionsDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions
        Permission::create(['name' => 'الفواتير']);
        Permission::create(['name' => 'العمليات على الفواتير']);
        Permission::create(['name' => 'تقارير']);
        Permission::create(['name' => 'الإعدادات']);


        Role::create(['name' => 'مدير النظام']);
        Role::create(['name' => '1مستخدم']);
        Role::create(['name' => '2مستخدم']);
        Role::create(['name' => 'مراقب']);
        Role::create(['name' => 'مدير الأقسام']);

    }
}
