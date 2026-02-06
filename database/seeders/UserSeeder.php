<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(attributes: [
            'name' => 'admin1',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        User::updateOrCreate([
            'name' => 'user1',
        ], [
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);
    }
}