<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            PermissionsTableSeeder::class,
            RolesTableSeeder::class,
            PermissionRoleTableSeeder::class,
            UsersTableSeeder::class,
            RoleUserTableSeeder::class,
            SettingTableSeeder::class,
            SliderSeeder::class,
            CareSeeder::class,
            OfferSeeder::class,
            DataSeeder::class,
            HonorSeeder::class,
        ]);
    }
}
