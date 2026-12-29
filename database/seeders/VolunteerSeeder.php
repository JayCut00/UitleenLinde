<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class VolunteerSeeder extends Seeder
{
    public function run(): void
    {
        $volunteers = [
            ['name' => 'Ria', 'email' => 'ria@linde.nl'],
            ['name' => 'Henk', 'email' => 'henk@linde.nl'],
        ];

        foreach ($volunteers as $volunteer) {
            User::updateOrCreate(
                ['email' => $volunteer['email']],
                ['name' => $volunteer['name'], 'password' => 'password', 'role' => UserRole::Vrijwilliger],
            );
        }
    }
}
