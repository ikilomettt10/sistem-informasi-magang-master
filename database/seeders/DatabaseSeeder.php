<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeder inti untuk menjalankan sistem (bukan data demo Temporary*).
     * Setelah migrate: php artisan db:seed
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            SettingSeeder::class,
            UserSeeder::class,
            ProgramStudiSeeder::class,
            JenisDokumenSeeder::class,
            KriteriaPenilaianSeeder::class,
            BobotPenilaianSeeder::class,
        ]);
    }
}
