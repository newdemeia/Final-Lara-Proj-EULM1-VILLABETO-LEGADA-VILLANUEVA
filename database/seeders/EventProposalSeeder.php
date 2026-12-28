<?php

namespace Database\Seeders;

use App\Models\EventProposal;
use App\Models\LcoAdmin;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EventProposalSeeder extends Seeder
{
    public function run(): void
    {
        // This record is for proposal-review metadata, not Laravel login.
        $admin = LcoAdmin::firstOrCreate(
            ['username' => 'admin@schoolorg.test'],
            [
                'full_name' => 'OrgTrack Administrator',
                'password_hash' => Hash::make('OrgTrackAdmin123!'),
            ]
        );

        $organizations = collect([
            'OrgTrack Demo Computing Society',
            'OrgTrack Demo Student Volunteers',
            'OrgTrack Demo Arts Council',
        ])->map(fn ($name) => Organization::firstOrCreate(
            [
                'org_name' => $name,
                'admin_id' => $admin->admin_id,
            ],
            [
                'description' => 'Synthetic demonstration organization.',
                'status' => 'approved',
            ]
        ))->values();

        // Create the demo officer without overwriting an existing password.
        $staff = User::firstOrNew([
            'email' => 'staff@schoolorg.test',
        ]);

        if (!$staff->exists) {
            $staff->name = 'OrgTrack Demo Officer';
            $staff->password = Hash::make('OrgTrackStaff123!');
        }

        $staff->role = 'staff';

        // Assign an organization only when the account has none.
        if ($staff->org_id === null) {
            $staff->org_id = $organizations->first()->org_id;
        }

        $staff->save();

        $activities = [
            ['Student Leadership Workshop', 'Conference Hall', 'pending'],
            ['Campus Digital Literacy Seminar', 'Computer Lab', 'approved'],
            ['Community Outreach Planning', 'Student Center', 'pending'],
            ['Arts and Culture Exhibit', 'Multi-Purpose Hall', 'approved'],
            ['Campus Volunteer Orientation', 'Auditorium', 'pending'],
            ['Study Skills Bootcamp', 'Library', 'rejected'],
            ['Sports Committee Meeting', 'Gymnasium', 'pending'],
            ['Peer Mentoring Session', 'Conference Hall', 'approved'],
            ['Environmental Awareness Forum', 'Student Center', 'pending'],
            ['Campus Innovation Forum', 'Computer Lab', 'pending'],
            ['Student Wellness Symposium', 'Auditorium', 'approved'],
            ['Career Preparation Workshop', 'Multi-Purpose Hall', 'rejected'],
        ];

        foreach ($activities as $index => [$title, $venue, $status]) {
            $organization = $organizations[$index % $organizations->count()];
            $reviewed = $status !== EventProposal::PENDING;

            EventProposal::firstOrCreate(
                [
                    'org_id' => $organization->org_id,
                    'title' => 'Demo: '.$title,
                ],
                [
                    'venue' => $venue,
                    'proposed_date' => now()->addDays($index + 7)->toDateString(),
                    'status' => $status,
                    'reviewed_by' => $reviewed ? $admin->admin_id : null,
                    'reviewed_at' => $reviewed ? now() : null,
                    'remarks' => $status === EventProposal::REJECTED
                        ? 'Revise the activity plan and resubmit.'
                        : null,
                ]
            );
        }
    }
}
