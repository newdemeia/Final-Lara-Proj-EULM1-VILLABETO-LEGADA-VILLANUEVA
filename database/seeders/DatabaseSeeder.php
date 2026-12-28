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
                'name' => 'OrgTrack Administrator',
                'password' => Hash::make('OrgTrackAdmin123!'),
                'role' => 'admin',
            ]
        );

        $this->call([
            EventProposalSeeder::class,
            AttendanceSeeder::class,
        ]);
    }
}