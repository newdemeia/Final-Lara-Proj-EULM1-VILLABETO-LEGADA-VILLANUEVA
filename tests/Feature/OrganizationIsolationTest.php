<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\EventProposal;
use App\Models\LcoAdmin;
use App\Models\Member;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationIsolationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $officer;
    private User $otherOfficer;
    private Organization $mine;
    private Organization $theirs;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->admin = $this->user('admin');
        $lco = LcoAdmin::create([
            'full_name' => 'LCO', 'username' => $this->admin->email, 'password_hash' => 'x',
        ]);

        [$this->mine, $this->theirs] = array_map(
            fn ($name) => Organization::create(['admin_id' => $lco->admin_id, 'org_name' => $name, 'status' => 'approved']),
            ['Mas-Amicus', 'Rival Society']
        );

        $this->officer = $this->user('staff', $this->mine);
        $this->otherOfficer = $this->user('staff', $this->theirs);
    }

    private function user(string $role, ?Organization $org = null): User
    {
        $user = User::factory()->create();
        $user->role = $role;
        $user->org_id = $org?->org_id;
        $user->save();

        return $user;
    }

    private function proposal(Organization $org, string $title): EventProposal
    {
        return EventProposal::create([
            'org_id' => $org->org_id, 'title' => $title, 'venue' => 'Hall',
            'proposed_date' => now()->addWeek()->toDateString(), 'status' => 'pending',
        ]);
    }

    private function approve(EventProposal $proposal): Event
    {
        $this->actingAs($this->admin)
            ->patch(route('event-proposals.review', $proposal), [
                'status' => 'approved', 'start_time' => '13:00', 'end_time' => '15:00',
            ])->assertSessionHas('success');

        return Event::where('proposal_id', $proposal->proposal_id)->firstOrFail();
    }

    private function attend(Event $event, User $by, string $name): Attendance
    {
        $this->actingAs($by)->post(route('attendances.store'), [
            'event_id' => $event->event_id, 'student_no' => '2026-1',
            'attendee_name' => $name, 'status' => 'present',
        ])->assertSessionHasNoErrors();

        return Attendance::where('attendee_name', $name)->firstOrFail();
    }

    public function test_approval_creates_the_event_and_rejection_does_not(): void
    {
        $event = $this->approve($this->proposal($this->mine, 'Vespers'));
        $this->assertSame('13:00', $event->start_at->format('H:i'));

        $rejected = $this->proposal($this->mine, 'No');
        $this->patch(route('event-proposals.review', $rejected), ['status' => 'rejected', 'remarks' => 'Revise']);
        $this->assertNull($rejected->fresh()->event);
    }

    public function test_dashboard_and_lists_show_only_own_data(): void
    {
        $mine = $this->approve($this->proposal($this->mine, 'Mine Event'));
        $theirs = $this->approve($this->proposal($this->theirs, 'Secret Event'));
        $this->attend($mine, $this->officer, 'My Attendee');
        $this->attend($theirs, $this->otherOfficer, 'Secret Attendee');
        $this->proposal($this->theirs, 'Secret Proposal');
        Member::create(['org_id' => $this->theirs->org_id, 'student_no' => '9', 'full_name' => 'Secret Member']);

        $this->actingAs($this->officer);

        $urls = [
            route('dashboard'), route('events.index'), route('attendances.index'), route('members.index'),
            route('event-proposals.index'), route('attendances.create'), route('event-proposals.create'),
        ];
        // Including a tampered filter in the query string.
        foreach (['events.index', 'attendances.index', 'members.index', 'event-proposals.index'] as $name) {
            $urls[] = route($name, ['org_id' => $this->theirs->org_id]);
        }
        $urls[] = route('attendances.index', ['event_id' => $theirs->event_id]);

        foreach ($urls as $url) {
            $this->get($url)->assertOk()->assertDontSee('Secret')->assertDontSee('Rival Society');
        }

        $this->get(route('dashboard'))->assertSee('Mas-Amicus')->assertSee('Mine Event')->assertSee('My Attendee')
            ->assertViewHas('attendanceCount', 1)->assertViewHas('eventsCount', 1)->assertViewHas('membersCount', 0);

        $this->actingAs($this->admin)->get(route('dashboard'))->assertOk()
            ->assertSee('Rival Society')->assertViewHas('attendanceCount', 2)->assertViewHas('eventsCount', 2);
        $this->get(route('events.show', $theirs))->assertOk()->assertSee('Secret Attendee');
    }

    public function test_officer_cannot_reach_another_organization_by_changing_ids(): void
    {
        $event = $this->approve($this->proposal($this->theirs, 'Secret Event'));
        $attendance = $this->attend($event, $this->otherOfficer, 'Secret Attendee');
        $proposal = $this->proposal($this->theirs, 'Secret Proposal');
        $member = Member::create(['org_id' => $this->theirs->org_id, 'student_no' => '9', 'full_name' => 'Secret Member']);

        $this->actingAs($this->officer);

        $this->get(route('event-proposals.show', $proposal))->assertForbidden();
        $this->get(route('event-proposals.edit', $proposal))->assertForbidden();
        $this->get(route('events.show', $event))->assertForbidden();
        $this->get(route('attendances.show', $attendance->attendance_id))->assertForbidden();
        $this->get(route('attendances.edit', $attendance->attendance_id))->assertForbidden();
        $this->delete(route('attendances.destroy', $attendance->attendance_id))->assertForbidden();
        $this->delete(route('members.destroy', $member))->assertForbidden();
        $this->get(route('organizations.show', $this->theirs))->assertForbidden();

        $payload = ['event_id' => $event->event_id, 'student_no' => 'x', 'attendee_name' => 'Intruder', 'status' => 'present'];
        $this->post(route('attendances.store'), $payload)->assertSessionHasErrors('event_id');
        $this->assertDatabaseMissing('attendances', ['attendee_name' => 'Intruder']);

        // A posted org_id is ignored.
        $this->post(route('members.store'), ['org_id' => $this->theirs->org_id, 'student_no' => '1', 'full_name' => 'Added']);
        $this->assertDatabaseHas('members', ['full_name' => 'Added', 'org_id' => $this->mine->org_id]);
    }

    public function test_officer_has_no_admin_powers(): void
    {
        $proposal = $this->proposal($this->mine, 'Own');
        $event = $this->approve($this->proposal($this->mine, 'Approved'));

        $this->actingAs($this->officer);

        $this->patch(route('event-proposals.review', $proposal), ['status' => 'approved'])->assertForbidden();
        $this->post(route('event-proposals.schedule', $proposal))->assertForbidden();
        $this->get(route('events.edit', $event))->assertForbidden();
        $this->delete(route('events.destroy', $event))->assertForbidden();
        $this->get(route('officer-accounts.index'))->assertForbidden();
        $this->patch(route('officer-accounts.update', $this->officer), ['org_id' => $this->theirs->org_id])->assertForbidden();
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->patch(route('profile.update'), [
            'name' => 'x', 'email' => $this->officer->email, 'org_id' => $this->theirs->org_id, 'role' => 'admin',
        ]);
        $this->assertSame($this->mine->org_id, $this->officer->fresh()->org_id);
        $this->assertFalse($this->officer->fresh()->isAdmin());
        $this->assertSame('pending', $proposal->fresh()->status);
    }

    public function test_unassigned_account_sees_nothing_until_admin_assigns_it(): void
    {
        $new = $this->user('staff');

        $this->actingAs($new)->get(route('dashboard'))->assertOk()->assertSee('Waiting for organization assignment');
        foreach (['events.index', 'attendances.index', 'members.index', 'event-proposals.index'] as $name) {
            $this->get(route($name))->assertForbidden();
        }

        $this->actingAs($this->admin)->get(route('officer-accounts.index'))->assertOk()->assertSee($new->email);
        $this->patch(route('officer-accounts.update', $new), ['org_id' => $this->mine->org_id]);
        $this->actingAs($new->fresh())->get(route('events.index'))->assertOk();
    }

    public function test_admin_pages_render_and_events_can_be_managed(): void
    {
        $event = $this->approve($this->proposal($this->mine, 'Vespers'));
        $attendance = $this->attend($event, $this->admin, 'Sam');
        $this->assertSame($this->admin->email, $attendance->recorder->display_name);

        $this->actingAs($this->admin);
        foreach ([
            route('events.index'), route('events.edit', $event), route('members.index'),
            route('organizations.index'), route('organizations.create'),
            route('organizations.show', $this->mine), route('organizations.edit', $this->mine),
            route('attendances.show', $attendance->attendance_id),
            route('attendances.edit', $attendance->attendance_id),
            route('event-proposals.show', $event->proposal_id), route('profile.edit'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->post(route('attendances.store'), [
            'event_id' => $event->event_id, 'student_no' => '2026-1', 'attendee_name' => 'Dup', 'status' => 'late',
        ])->assertSessionHasErrors('student_no');

        $this->delete(route('events.destroy', $event))->assertSessionHas('error');
        $this->put(route('events.update', $event), [
            'title' => 'Moved', 'venue' => 'Gym', 'start_at' => '2027-01-05T10:00',
            'end_at' => '2027-01-05T11:00', 'status' => 'cancelled',
        ])->assertSessionHas('success');
        $this->assertSame('cancelled', $event->fresh()->status);
    }
}
