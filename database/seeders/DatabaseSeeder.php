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
            ['email' => 'admin@schoolorg.test'],
            [
                'name' => 'OrgSync Administrator',
                'password' => Hash::make('OrgSyncAdmin123!'),
                'role' => 'admin',
            ]
        );

        $this->call(EventProposalSeeder::class);
        $this->call(AttendanceSeeder::class);
    }
}