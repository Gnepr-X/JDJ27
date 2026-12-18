<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@jdj27.com'],
            [
                'name' => 'Admin JDJ 27',
                'password' => Hash::make('123456789'),
            ]
        );

        $this->call(DoyenneSeeder::class);
    }
}