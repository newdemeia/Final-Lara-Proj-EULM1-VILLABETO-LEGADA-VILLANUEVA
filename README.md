# OrgTrack — Member 1 Contribution

**Project:** OrgTrack — Organization and Event Management System  
**Member:** 1 — Villabeto  
**Framework:** Laravel 13  
**Language:** PHP  
**Database:** SQLite (local development)  
**Branch:** `dev-member1-VILLABETO`

## 1. Overview

OrgTrack is a web-based organization and event management system designed to help manage school organizations, their members, events, and attendance.

As Member 1, my contribution focuses on establishing the Laravel application foundation, implementing authentication and role-based access control, developing the dashboard, creating the shared interface layout, and providing organization management functionality.

## 2. Scope of Contribution

### A. Laravel Application Foundation
- Set up the Laravel application structure.
- Organized controllers, models, middleware, routes, and Blade views.
- Configured environment variables and database connectivity.
- Prepared the application for integration with other members' modules.

### B. Authentication and User Management
- Implemented login and registration functionality.
- Implemented logout functionality.
- Used Laravel authentication features to manage user sessions.
- Prevented newly registered users from assigning themselves the administrator role.

### C. Role-Based Access Control
- Implemented Admin and Staff roles.
- Added middleware to restrict administrator-only pages and actions.
- Restricted unauthorized users from accessing protected routes.
- Displayed role information in the shared application interface.

### D. Dashboard
- Created the main dashboard interface.
- Added summary cards for organization, event, attendance, and pending event proposal counts.
- Integrated a Chart.js chart for monthly event information.
- Added a section for upcoming events.
- Organized dashboard information into a responsive layout.

### E. Shared Layout and Navigation
- Created a reusable Blade layout for application pages.
- Implemented shared navigation, sidebar, and top bar components.
- Applied consistent styling across the interface.
- Customized the application branding to use OrgTrack instead of the default Laravel branding.

### F. Organization Management
- Created organization management routes and controller actions.
- Developed Blade views for listing, creating, viewing, editing, and managing organizations.
- Restricted organization management routes to authorized administrators.

## 3. Technologies Used

| Technology | Purpose |
|---|---|
| Laravel 13 | Backend web application framework |
| PHP | Server-side programming |
| Blade | Dynamic page templates |
| SQLite | Local development database |
| HTML and CSS | Page structure and styling |
| JavaScript | Client-side interactions |
| Chart.js | Dashboard chart visualization |
| Git and GitHub | Version control and collaboration |

## 4. Project Structure

The following directories contain the main areas related to my contribution:

```text
app/
├── Http/
│   ├── Controllers/
│   │   └── DashboardController.php
│   └── Middleware/
│       └── EnsureUserIsAdmin.php
└── Models/

database/
└── migrations/

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── organizations/
    └── dashboard.blade.php

routes/
└── web.php

public/
└── images/
```

Other Laravel configuration, authentication, testing, and dependency files are included in the project as required.

## 5. Security Measures

- Protected routes using authentication and role-checking middleware.
- Restricted administrator functionality to authorized users.
- Prevented users from granting themselves administrator privileges during registration.
- Kept environment-specific configuration in `.env`, which should not be committed to GitHub.
- Excluded local database files and other sensitive development files from version control.

## 6. Testing and Verification

The following areas were tested during development:

- User login and registration.
- User logout.
- Access restrictions for Admin and Staff roles.
- Prevention of administrator self-assignment during registration.
- Dashboard summary card and chart rendering.
- Display of upcoming events.
- Organization management routes and views.
- PHP syntax checks for relevant controllers.

**Note:** Dashboard counts and other database-dependent features should be verified using actual database records. Visual rendering alone does not confirm that every function is fully integrated.

## 7. Setup Instructions

### Prerequisites
- PHP compatible with Laravel 13
- Composer
- Node.js and npm
- Git

### Installation

1. Clone the repository and enter the project directory:

   ```bash
   git clone <repository-url>
   cd <project-directory>
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the local environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows PowerShell, use:

   ```powershell
   Copy-Item .env.example .env
   ```

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Configure SQLite in `.env`:

   ```env
   DB_CONNECTION=sqlite
   ```

   Ensure that the SQLite database file exists at `database/database.sqlite` before running migrations. Create an empty file if needed.

6. Run the database migrations:

   ```bash
   php artisan migrate
   ```

7. Install frontend dependencies and build the assets:

   ```bash
   npm install
   npm run build
   ```

8. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

9. Open the local URL shown in the terminal, usually `http://127.0.0.1:8000`.

**Important:** Configure any required database settings and follow the project's actual authentication and seeding setup before testing. Do not run destructive database commands against a database containing important data.

## 8. Git Branch

My work is maintained on the following development branch:

```text
dev-member1-VILLABETO
```

To switch to the branch:

```bash
git checkout dev-member1-VILLABETO
```

Changes should be committed and pushed to this branch before being reviewed or merged into the main project branch.

## 9. Conclusion

My contribution establishes the core application structure and shared interface of OrgTrack. It provides authentication, role-based access control, a dashboard, reusable navigation, and organization management functionality to support the integration of the other project modules.

The remaining modules and their integrations can be developed by the other team members and combined with this foundation through Git collaboration.

## Member 2 module

See [Event Proposal Management](docs/member2-villanueva.md) for scope, setup, demo accounts, routes, integration and tests.
