<?php

namespace Database\Seeders;

use App\Models\Sacco;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Create one Sacco and its administrator so there is someone to log in as.
     */
    public function run(): void
    {
        $sacco = Sacco::firstOrCreate(
            ['name' => 'Demo Sacco'],
            ['settlement_interval' => 'weekly']
        );

        User::updateOrCreate(
            ['email' => 'admin@sacco.test'],
            [
                'name' => 'Sacco Administrator',
                'password' => 'password',
                'role' => 'admin',
                'sacco_id' => $sacco->id,
            ]
        );
    }
}
