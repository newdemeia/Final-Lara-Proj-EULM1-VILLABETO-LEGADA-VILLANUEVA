# OrgTrack — Member 2: Event Proposal Management

**Member:** Joshua B. Villanueva
**Development branch:** `dev-member2-VILLANUEVA`
**Stack:** Laravel 13, PHP, Blade, SQLite, Tailwind CSS and JavaScript

## Scope

This development module extends the existing Laravel application in `dev-member1-VILLABETO` (foundation snapshot `dd1028e047e2ed7daf2759aa8d7e0ffb57a9bd04`). It implements the primary record that Member 3's event transaction module can reference. Confirm this division with the group leader.

The foundation already defines the `event_proposals` table; do not create a second table or rewrite the original shared migration. Member 2 adds a reversible indexes migration for status/date and organization/date lookups and completes the existing model, forms, controller, navigation and routes.

## Features

- List, view, submit and update event proposals with authenticated Admin and Staff accounts.
- Search across event title, venue and organization name; filter by organization and status; paginate ten per page.
- Select an existing organization from a dropdown. The current ERD does not assign staff to individual organizations; both roles see all proposals and can select existing organizations. Confirm if a narrower policy is required.
- Validate organization ID, title, venue and proposed date on the server. Submit proposals as pending regardless of extra client fields.
- Admin-only review and deletion, enforced by the foundation's `EnsureUserIsAdmin` middleware. Rejection requires remarks; approval/rejection records the matching LCO administrator and review timestamp.
- Edit pending or rejected proposals only. Editing a rejected proposal resets it to pending and clears the old review. Approved proposals are locked against editing. Proposals linked to events cannot be edited/deleted; a foreign key restricts deletion.
- Flash messages, field-level validation errors, CSRF tokens, JavaScript delete confirmation and conditional remarks requirement.
- 12 synthetic proposal seed records, demo staff account and matching LCO admin. Seed only a disposable local demonstration database.
- Feature tests for the above behaviors.

## Data relationship

```text
organizations                  event_proposals                 events
org_id (PK)  1 ──────────── *  org_id (FK)
                              proposal_id (PK) 1 ─────────── 0..1 proposal_id (unique FK)
                              reviewed_by (nullable FK) ──── lco_admins.admin_id
```

Member 3 should select only approved proposals with no linked event and use the proposal's `org_id`, title and venue when creating the event. Server-side validation must reject pending/rejected proposals, mismatched organizations and duplicate proposal IDs. The event creation logic is Member 3's responsibility and is not implemented by this patch.

## Routes

| Method | Path | Purpose | Role |
| --- | --- | --- | --- |
| GET | /event-proposals | List/search/filter | Admin, Staff |
| GET | /event-proposals/create | Create form | Admin, Staff |
| POST | /event-proposals | Store pending proposal | Admin, Staff |
| GET | /event-proposals/{eventProposal} | Details | Admin, Staff |
| GET | /event-proposals/{eventProposal}/edit | Edit form | Admin, Staff |
| PUT/PATCH | /event-proposals/{eventProposal} | Update eligible proposal | Admin, Staff |
| PATCH | /event-proposals/{eventProposal}/review | Approve/reject pending proposal | Admin only |
| DELETE | /event-proposals/{eventProposal} | Delete unlinked proposal | Admin only |

## Setup on Windows (PowerShell)

Run these commands from the root of the Laravel repository after applying the module. For a fresh local checkout:

```powershell
php -v
composer --version
node -v
npm -v
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env; php artisan key:generate }
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Verify `DB_CONNECTION=sqlite` in `.env`, and make sure no stale DB_DATABASE override or database URL points to a production/shared database. PHP and Composer must satisfy the actual composer.lock (do not ignore platform requirements). Keep .env, vendor, node_modules, built assets and local SQLite files out of Git. Do not use migrate:fresh on a database with important records.

Access http://127.0.0.1:8000 and log in. These are local synthetic accounts from the existing and new seeders; do not use them in a deployed environment:

| Role | Email | Demo password |
| --- | --- | --- |
| Admin | admin@schoolorg.test | OrgSyncAdmin123! |
| Staff | staff@schoolorg.test | OrgTrackStaff123! |

The Admin account password comes from the existing foundation DatabaseSeeder. Member 2's seeder links the LCO reference and creates the Staff account if it does not already exist.

## Validation and demo checklist

```powershell
php artisan route:list --path=event-proposals
php artisan test --filter=EventProposalManagementTest
```

1. Staff: sign in, use Event Proposals in the sidebar, see seeded records, search, filter, browse page 2.
2. Staff: enter a new proposal and observe pending status; try invalid fields; edit valid pending record.
3. Admin: review a pending proposal; reject with remarks, then switch to Staff and edit/resubmit it. Approve another.
4. Staff: verify no Delete/Review controls. Admin: verify deletion with confirmation of an unlinked demo proposal.
5. Check the dashboard pending proposal count changes when proposals are submitted/reviewed.
6. Run tests and capture actual screenshots of list, create, show, edit and review pages.
7. After Member 3 integrates event creation, verify approved proposal is used and cannot be deleted while linked.

The code was checked against the downloaded repository, but the preparation environment lacks PHP and Composer. No runtime, migration, PHPUnit or browser rendering result is claimed. Run the above validation locally before committing or creating a PR.

## Suggested demonstration explanation

EventProposalController handles HTTP actions. EventProposalRequest and ReviewEventProposalRequest implement server-side validation and the role check for reviews. Eloquent relationships connect the proposal to Organization, LcoAdmin and Event using the existing custom keys. The migration adds lookup indexes rather than rebuilding the shared database. Blade renders the shared OrgTrack layout, forms, and status controls. Authentication and the admin middleware guard the routes independently of what buttons the UI displays.
