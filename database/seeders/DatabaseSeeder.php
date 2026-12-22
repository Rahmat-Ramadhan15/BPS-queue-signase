<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bpstolitoli.local'],
            [
                'name' => 'Admin Prakom',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@bpstolitoli.local'],
            [
                'name' => 'Operator PST',
                'password' => Hash::make('password123'),
                'role' => 'operator',
            ]
        );

        $this->call(SettingSeeder::class);
    }
}
