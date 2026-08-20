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
                'password' => Hash::make('Poliwangi#2k26!'),
                'image' => 'default.png',
            ]
        );

        $superAdmin->forceFill([
            'password' => Hash::make('Poliwangi#2k26!'),
        ])->save();

        $superAdmin->syncRoles(['Super_Admin']);
    }
}