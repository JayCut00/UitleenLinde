<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['name' => 'Sanne', 'email' => 'sanne@linde.nl'],
            ['name' => 'Kees', 'email' => 'kees@linde.nl'],
            ['name' => 'Fatima', 'email' => 'fatima@linde.nl'],
            ['name' => 'Joost', 'email' => 'joost@linde.nl'],
            ['name' => 'Marijke', 'email' => 'marijke@linde.nl'],
        ];

        foreach ($members as $member) {
            User::updateOrCreate(
                ['email' => $member['email']],
                ['name' => $member['name'], 'password' => 'password', 'role' => UserRole::Lid],
            );
        }
    }
}
