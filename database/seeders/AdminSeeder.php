<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Admin::firstOrCreate(
            ['email' => 'admin@pendma.id'],
            [
                'nama' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        Admin::firstOrCreate(
            ['email' => 'moderator@pendma.id'],
            [
                'nama' => 'Moderator',
                'password' => Hash::make('password123'),
                'role' => 'moderator',
                'is_active' => true,
            ]
        );
    }
}
