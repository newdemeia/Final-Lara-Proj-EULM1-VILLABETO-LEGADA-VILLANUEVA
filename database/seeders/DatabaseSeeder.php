<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@schoolorg.test',
        ]);

        if (!$admin->exists) {
            $admin->name = 'OrgTrack Administrator';
            $admin->password = Hash::make('OrgTrackAdmin123!');
        }

        $admin->role = 'admin';
        $admin->save();

        $this->call(EventProposalSeeder::class);
        $this->call(AttendanceSeeder::class);
    }
}
