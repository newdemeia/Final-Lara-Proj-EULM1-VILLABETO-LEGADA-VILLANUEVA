# OrgTrack - Organization and Event Management System

## Project Information

- **Project:** OrgTrack
- **Group Members:** Member 1 - Villabeto, Member 2 Villanueva, Member 3 Legada
- **Framework:** Laravel 13
- **Language:** PHP
- **Database:** SQLite for local development
- **Development Branch:** `dev-member1-VILLABETO`

## 1. Project Overview

OrgTrack is a web-based system designed to help manage school organizations, organization members, event proposals, events, and attendance records.

The system aims to reduce manual paperwork by providing a centralized platform for organization management and event coordination.

**Member 1** - My contribution focuses on the Laravel application foundation, authentication, role-based access control, dashboard, shared interface, and organization management functionality.

## 2. Scope of Contribution

### A. Application Foundation
- Organized the Laravel application structure.
- Prepared controllers, models, middleware, routes, and Blade views.
- Configured the application for local database development.
- Prepared shared components for integration with other team members' modules.

### B. Authentication
- Implemented login, registration, and logout functionality.
- Used Laravel authentication features to manage user sessions.
- Prevented newly registered users from assigning themselves the administrator role.

### C. Role-Based Access Control
- Implemented administrator and staff role handling.
- Added middleware for administrator-only access.
- Restricted unauthorized users from accessing protected routes.
- Displayed role information in the shared application interface.

### D. Dashboard
- Created the main dashboard interface.
- Added summary cards for organizations, events, attendance, and pending event proposals.
- Integrated a Chart.js visualization for event information.
- Added an upcoming-events section.
- Organized dashboard content into a responsive layout.

### E. Shared Layout and Branding
- Created reusable Blade layout components.
- Organized shared navigation, sidebar, and top-bar elements.
- Applied consistent interface styling.
- Replaced default Laravel branding with OrgTrack branding.

### F. Organization Management
- Created organization management routes and controller actions.
- Prepared views for listing, creating, viewing, and editing organizations.
- Applied administrator access restrictions to organization management routes.

## 3. Technologies Used

| Technology | Purpose |
|---|---|
| Laravel 13 | Backend web framework |
| PHP | Server-side programming |
| Blade | Dynamic page templates |
| SQLite | Local development database |
| HTML and CSS | Page structure and styling |
| JavaScript | Client-side interactions |
| Chart.js | Dashboard data visualization |
| Git and GitHub | Version control and collaboration |

## 4. Main Project Structure

```text
app/
|-- Http/
|   |-- Controllers/
|   |   |-- DashboardController.php
|   |   |-- OrganizationController.php
|   |-- Middleware/
|       |-- EnsureUserIsAdmin.php
|-- Models/

database/
|-- migrations/
|-- seeders/

resources/
|-- views/
|   |-- layouts/
|   |-- organizations/
|   |-- dashboard.blade.php

routes/
|-- web.php

public/
|-- images/
```

Other Laravel configuration, authentication, testing, and dependency files are included in the project.

## 5. Security Measures

- Protected application routes with authentication middleware.
- Restricted administrator-only functions using role-checking middleware.
- Prevented public registration from granting administrator privileges.
- Kept environment-specific configuration in `.env`.
- Excluded local database files and environment secrets from version control.

## 6. Testing and Verification

The following areas were checked during development:

- Login, registration, and logout.
- Role-based access restrictions.
- Prevention of administrator self-assignment during registration.
- Dashboard interface and chart rendering.
- Organization management routes and views.
- PHP syntax for relevant controllers.

Database-dependent functionality should also be tested with actual records. A displayed dashboard card or chart does not, by itself, prove that its database integration is working correctly.

## 7. Installation and Setup

### Prerequisites

Install the following before starting:

- PHP compatible with Laravel 13
- Composer
- Node.js and npm
- Git

### Step 1: Clone the repository

```bash
git clone <repository-url>
cd <project-directory>
```

Replace the placeholders with the repository URL and directory name.

### Step 2: Install PHP dependencies

```bash
composer install
```

### Step 3: Create the environment file

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

If `.env` already exists, do not overwrite your existing configuration.

### Step 4: Generate the application key

```bash
php artisan key:generate
```

### Step 5: Configure SQLite

In `.env`, configure the database connection:

```env
DB_CONNECTION=sqlite
```

Create the SQLite database file if it does not exist:

```powershell
if (-not (Test-Path .\database\database.sqlite)) {
    New-Item -ItemType File -Path .\database\database.sqlite
}
```

Check any additional database settings in `.env.example` and ensure they match the project's configuration.

### Step 6: Run database migrations

```bash
php artisan migrate
```

Use the project's documented seeding procedure if initial accounts or sample records are required.

### Step 7: Install and build frontend assets

```bash
npm install
npm run build
```

### Step 8: Start the development server

```bash
php artisan serve
```

Open the local URL displayed in the terminal, usually `http://127.0.0.1:8000`.

**Important:** Keep `.env` private. Do not commit environment secrets or your local database. Avoid destructive database commands when important records are present.

## 8. Git Collaboration

My work is maintained on the following branch:

```text
dev-member1-VILLABETO
```

To switch to the branch:

```bash
git switch dev-member1-VILLABETO
```

After making and testing a meaningful change, commit the relevant files and push the branch:

```bash
git add README.md
git commit -m "Improve OrgTrack project documentation"
git push origin dev-member1-VILLABETO
```

Review changes before committing, and never include `.env` or local database files.

## 9. Conclusion

My contribution establishes the core OrgTrack application foundation, including authentication, role-based access control, the dashboard, shared interface, and organization management functionality.

This foundation supports integration with the event proposal, event management, membership, and attendance modules developed collaboratively by the team.

## Screenshots

### Organization Management

![OrgTrack Organizations](public/images/screenshots/organizations.png)

**Member 2**

<<<<<<< Updated upstream
**Member 3**
=======
## Member 2 module

See [Event Proposal Management](docs/member2-villanueva.md) for scope, setup, demo accounts, routes, integration and tests.

## Member 3

Event management and other assigned functionality will be documented here as the module is integrated.

## Roles and organization access

| Role | Sees | Can do |
|---|---|---|
| LCO Administrator (`users.role = admin`) | All organizations | Review proposals, edit events, assign officer accounts, manage attendance and members |
| Officer (`staff` with `org_id`) | Only their organization | Submit and edit own proposals, record attendance, manage member list |
| Unassigned account | Nothing | Waits for the administrator |

After pulling these changes run `php artisan migrate`, then assign each officer under **Officer Accounts**.
Approving a proposal creates its event.

When adding a new page that reads organization data, query it with `Model::visibleTo($user)` and check single records with `$user->canAccessOrganization($orgId)`.
>>>>>>> Stashed changes
