<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['username' => 'root'],
            [
                'name' => 'root',
                'email' => 'root@gmail.com',
                'password' => Hash::make('root'),
                'image' => 'default.png',
            ]
        );
        $superAdmin->syncRoles(['Super_Admin']);
    }
}