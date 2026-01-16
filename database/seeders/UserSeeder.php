<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Demo User',
            'email' => 'user@demo.com',
            'password' => Hash::make('password'),
        ]);

        echo "Mobile User seeded: user@demo.com / password\n";
    }
}
