<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\EventProposal;
use App\Models\OrgAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        // Create one demonstration account for each organization.
        $organizations = \App\Models\Organization::all();

        foreach ($organizations as $organization) {
            OrgAccount::firstOrCreate(
                ['username' => 'attendance.demo.' . $organization->org_id . '@schoolorg.test'],
                [
                    'org_id' => $organization->org_id,
                    'password_hash' => Hash::make('AttendanceDemo123!'),
                    'is_active' => true,
                ]
            );
        }

        // Create Events from approved proposals.
        $proposals = EventProposal::where('status', EventProposal::APPROVED)->get();

        foreach ($proposals as $proposal) {
            Event::firstOrCreate(
                ['proposal_id' => $proposal->proposal_id],
                [
                    'org_id' => $proposal->org_id,
                    'title' => $proposal->title,
                    'venue' => $proposal->venue,
                    'start_at' => $proposal->proposed_date->copy()->setTime(9, 0),
                    'end_at' => $proposal->proposed_date->copy()->setTime(17, 0),
                    'status' => 'scheduled',
                ]
            );
        }

        // Prepare attendance demonstration records.
        $events = Event::with('organization.orgAccounts')->get();

        if ($events->isEmpty()) {
            return;
        }

        $students = [
            ['2026-0001', 'Alex Santos', 'present'],
            ['2026-0002', 'Maria Reyes', 'present'],
            ['2026-0003', 'John Cruz', 'late'],
            ['2026-0004', 'Angela Garcia', 'present'],
            ['2026-0005', 'Mark Dela Cruz', 'absent'],
            ['2026-0006', 'Sofia Mendoza', 'excused'],
            ['2026-0007', 'Daniel Flores', 'present'],
            ['2026-0008', 'Isabella Ramos', 'late'],
            ['2026-0009', 'Gabriel Torres', 'present'],
            ['2026-0010', 'Camille Rivera', 'present'],
        ];

        foreach ($students as $index => [$studentNo, $name, $status]) {
            $event = $events[$index % $events->count()];

            $account = OrgAccount::where('org_id', $event->org_id)
                ->where('is_active', true)
                ->first();

            if (!$account) {
                continue;
            }

            $timeIn = in_array($status, ['present', 'late'], true)
                ? $event->start_at->copy()->addMinutes($status === 'late' ? 30 : 0)
                : null;

            $timeOut = $timeIn
                ? $event->end_at->copy()
                : null;

            Attendance::updateOrCreate(
                [
                    'event_id' => $event->event_id,
                    'student_no' => $studentNo,
                ],
                [
                    'recorded_by' => $account->account_id,
                    'attendee_name' => $name,
                    'time_in' => $timeIn,
                    'time_out' => $timeOut,
                    'status' => $status,
                ]
            );
        }
    }
}