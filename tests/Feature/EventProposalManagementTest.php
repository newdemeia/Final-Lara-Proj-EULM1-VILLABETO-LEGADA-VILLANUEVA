<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventProposal;
use App\Models\LcoAdmin;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventProposalManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;

    private User $admin;

    private LcoAdmin $reviewer;

    private Organization $organization;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        // Create the Laravel administrator.
        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        // Link the Laravel administrator to an LCO administrator record.
        $this->reviewer = LcoAdmin::create([
            'full_name' => $this->admin->name,
            'username' => $this->admin->email,
            'password_hash' => 'test-placeholder-not-a-real-password',
        ]);

        // Create the officer's organization.
        $this->organization = Organization::create([
            'admin_id' => $this->reviewer->admin_id,
            'org_name' => 'Test Computing Society',
            'status' => 'approved',
        ]);

        // Create an officer and explicitly assign their organization.
        $this->staff = User::factory()->create([
            'role' => 'staff',
        ]);

        $this->staff->org_id = $this->organization->org_id;
        $this->staff->save();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'org_id' => $this->organization->org_id,
            'title' => 'Leadership Workshop',
            'venue' => 'Conference Hall',
            'proposed_date' => now()->addWeek()->toDateString(),
        ], $overrides);
    }

    private function proposal(array $overrides = []): EventProposal
    {
        return EventProposal::create($this->payload($overrides));
    }

    public function test_guests_cannot_access_proposals(): void
    {
        $this->get(route('event-proposals.index'))
            ->assertRedirect(route('login'));

        $this->post(
            route('event-proposals.store'),
            $this->payload()
        )->assertRedirect(route('login'));
    }

    public function test_staff_can_create_view_and_edit_pending_proposals(): void
    {
        $this->actingAs($this->staff);

        $this->get(route('event-proposals.create'))
            ->assertOk();

        $this->post(
            route('event-proposals.store'),
            $this->payload([
                'status' => 'approved',
                'reviewed_by' => $this->reviewer->admin_id,
            ])
        )->assertSessionHas('success');

        $proposal = EventProposal::firstOrFail();

        // Officers cannot approve their own proposals by submitting extra fields.
        $this->assertSame('pending', $proposal->status);
        $this->assertNull($proposal->reviewed_by);

        $this->get(route('event-proposals.show', $proposal))
            ->assertOk()
            ->assertSee('Leadership Workshop');

        $this->get(route('event-proposals.edit', $proposal))
            ->assertOk();

        $this->put(
            route('event-proposals.update', $proposal),
            $this->payload([
                'title' => 'Revised Workshop',
            ])
        )
            ->assertRedirect(route('event-proposals.show', $proposal))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('event_proposals', [
            'proposal_id' => $proposal->proposal_id,
            'title' => 'Revised Workshop',
        ]);
    }

    public function test_invalid_fields_are_rejected(): void
    {
        $this->actingAs($this->staff)
            ->post(route('event-proposals.store'), [
                'org_id' => 999999,
                'title' => '',
                'venue' => '',
                'proposed_date' => now()->subDay()->toDateString(),
            ])
            ->assertSessionHasErrors([
                'title',
                'venue',
                'proposed_date',
            ]);

        $this->assertDatabaseCount('event_proposals', 0);
    }

    public function test_search_filters_and_paginates_proposals(): void
    {
        $this->proposal([
            'title' => 'Unique Robotics Workshop',
        ]);

        foreach (range(1, 11) as $i) {
            $this->proposal([
                'title' => 'Activity '.$i,
            ]);
        }

        $this->actingAs($this->staff)
            ->get(route('event-proposals.index'))
            ->assertOk()
            ->assertViewHas(
                'proposals',
                fn ($paginator) => $paginator->total() === 12
                    && $paginator->count() === 10
            );

        $this->get(route('event-proposals.index', [
            'search' => 'Robotics',
            'status' => 'pending',
        ]))
            ->assertOk()
            ->assertSee('Unique Robotics Workshop')
            ->assertDontSee('Activity 1');
    }

    public function test_staff_cannot_review_or_delete_proposals(): void
    {
        $proposal = $this->proposal();

        $this->actingAs($this->staff)
            ->patch(
                route('event-proposals.review', $proposal),
                ['status' => 'approved']
            )
            ->assertForbidden();

        $this->delete(
            route('event-proposals.destroy', $proposal)
        )->assertForbidden();

        $this->assertDatabaseHas('event_proposals', [
            'proposal_id' => $proposal->proposal_id,
            'status' => 'pending',
        ]);
    }

    public function test_admin_review_sets_reviewer_and_locks_approved_proposal(): void
    {
        $proposal = $this->proposal();

        $this->actingAs($this->admin)
            ->patch(
                route('event-proposals.review', $proposal),
                ['status' => 'approved']
            )
            ->assertSessionHas('success');

        $proposal->refresh();

        $this->assertSame('approved', $proposal->status);

        $this->assertEquals(
            $this->reviewer->admin_id,
            $proposal->reviewed_by
        );

        $this->assertNotNull($proposal->reviewed_at);

        $this->put(
            route('event-proposals.update', $proposal),
            $this->payload(['title' => 'Changed'])
        )->assertForbidden();
    }

    public function test_rejected_proposal_requires_remarks_and_can_be_resubmitted(): void
    {
        $proposal = $this->proposal();

        $this->actingAs($this->admin)
            ->patch(
                route('event-proposals.review', $proposal),
                ['status' => 'rejected']
            )
            ->assertSessionHasErrors('remarks');

        $this->patch(
            route('event-proposals.review', $proposal),
            [
                'status' => 'rejected',
                'remarks' => 'Revise the venue.',
            ]
        )->assertSessionHas('success');

        $this->actingAs($this->staff)
            ->put(
                route('event-proposals.update', $proposal),
                $this->payload([
                    'venue' => 'Library Hall',
                ])
            )
            ->assertSessionHas('success');

        $proposal->refresh();

        $this->assertSame('pending', $proposal->status);
        $this->assertNull($proposal->reviewed_by);
        $this->assertNull($proposal->reviewed_at);
        $this->assertNull($proposal->remarks);
    }

    public function test_admin_without_lco_link_cannot_review(): void
    {
        $proposal = $this->proposal();

        $unlinkedAdmin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($unlinkedAdmin)
            ->patch(
                route('event-proposals.review', $proposal),
                ['status' => 'approved']
            )
            ->assertSessionHas('error');

        $this->assertSame(
            'pending',
            $proposal->fresh()->status
        );
    }

    public function test_admin_can_delete_unlinked_proposal_but_not_linked_proposal(): void
    {
        $unlinked = $this->proposal();

        $linked = $this->proposal([
            'status' => 'approved',
            'title' => 'Linked Activity',
        ]);

        Event::forceCreate([
            'proposal_id' => $linked->proposal_id,
            'org_id' => $this->organization->org_id,
            'title' => 'Linked Activity',
            'venue' => 'Hall',
            'start_at' => now()->addWeek(),
            'end_at' => now()->addWeek()->addHour(),
            'status' => 'scheduled',
        ]);

        $this->actingAs($this->admin)
            ->delete(
                route('event-proposals.destroy', $linked)
            )
            ->assertSessionHas('error');

        $this->assertModelExists($linked);

        $this->delete(
            route('event-proposals.destroy', $unlinked)
        )
            ->assertRedirect(route('event-proposals.index'))
            ->assertSessionHas('success');

        $this->assertModelMissing($unlinked);
    }

    public function test_demo_seeder_creates_twelve_proposals_without_duplicates(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(
            12,
            EventProposal::where('title', 'like', 'Demo:%')->count()
        );

        $this->assertDatabaseHas('users', [
            'email' => 'staff@schoolorg.test',
            'role' => 'staff',
        ]);

        $this->assertDatabaseHas('lco_admins', [
            'username' => 'admin@schoolorg.test',
        ]);

        $demoOfficer = User::where(
            'email',
            'staff@schoolorg.test'
        )->firstOrFail();

        $this->assertNotNull($demoOfficer->org_id);

        $this->assertDatabaseHas('organizations', [
            'org_id' => $demoOfficer->org_id,
        ]);
    }

    public function test_staff_cannot_access_another_organizations_proposal(): void
    {
        $otherOrganization = Organization::create([
            'admin_id' => $this->reviewer->admin_id,
            'org_name' => 'Other Test Organization',
            'status' => 'approved',
        ]);

        $proposal = $this->proposal([
            'org_id' => $otherOrganization->org_id,
            'title' => 'Private Organization Activity',
        ]);

        $this->actingAs($this->staff)
            ->get(route('event-proposals.show', $proposal))
            ->assertForbidden();

        $this->get(route('event-proposals.edit', $proposal))
            ->assertForbidden();

        $this->put(
            route('event-proposals.update', $proposal),
            $this->payload([
                'title' => 'Unauthorized Change',
            ])
        )->assertForbidden();

        $this->assertDatabaseHas('event_proposals', [
            'proposal_id' => $proposal->proposal_id,
            'title' => 'Private Organization Activity',
        ]);
    }

    public function test_staff_cannot_submit_a_proposal_for_another_organization(): void
    {
        $otherOrganization = Organization::create([
            'admin_id' => $this->reviewer->admin_id,
            'org_name' => 'Another Test Organization',
            'status' => 'approved',
        ]);

        $this->actingAs($this->staff)
            ->post(
                route('event-proposals.store'),
                $this->payload([
                    'org_id' => $otherOrganization->org_id,
                    'title' => 'My Organization Workshop',
                ])
            )
            ->assertSessionHas('success');

        $proposal = EventProposal::where(
            'title',
            'My Organization Workshop'
        )->firstOrFail();

        $this->assertEquals(
            $this->organization->org_id,
            $proposal->org_id
        );

        $this->assertNotEquals(
            $otherOrganization->org_id,
            $proposal->org_id
        );
    }

    public function test_staff_without_an_organization_cannot_manage_proposals(): void
    {
        $unassignedStaff = User::factory()->create([
            'role' => 'staff',
        ]);

        $this->actingAs($unassignedStaff)
            ->get(route('event-proposals.index'))
            ->assertForbidden();

        $this->get(route('event-proposals.create'))
            ->assertForbidden();

        $this->post(
            route('event-proposals.store'),
            $this->payload()
        )->assertForbidden();

        $this->assertDatabaseCount('event_proposals', 0);
    }
}
