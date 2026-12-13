# Hostel Room Reservation — Website Environment

A PHP and MySQL starter environment for the IMS-207 / IMS-301 2026 Fall term project. The package contains the agreed project foundation, the selected Dribbble design reference, and a ready-to-open directory scaffold.

**Status:** structure and planning documents are prepared. Booking, admin, database, and page functionality have not been implemented yet.

## Requirements for local development

- PHP 8.1+ with PDO MySQL enabled
- MySQL 8+ or MariaDB equivalent
- Apache (for example through XAMPP) or PHP's built-in development server
- A code editor such as VS Code

## Start later

1. Copy `.env.example` to `.env` and add local database settings. Never publish real credentials.
2. Create the database and add schema/seed instructions when implementation begins.
3. Serve the `public/` directory as the document root.
4. Follow `docs/07-build-roadmap.md` in order.

## Structure

```text
app/                 Application code, grouped by responsibility
  Controllers/       Public and admin request handling
  Core/              Shared application foundations
  Models/            Database entities and queries
  Services/          Reservation and availability rules
  Views/             Page templates
config/              Local configuration templates
database/            Schema and fictional seed data (to be created)
docs/                Scope, requirements, data model, UI, security, roadmap
public/              Web document root and public assets
  assets/css/        Stylesheets
  assets/js/         Browser scripts
  assets/images/     Public images
routes/              Route map
storage/logs/        Local logs; do not commit runtime logs
storage/uploads/     Reserved for future uploads; no upload feature is in scope
```

See `docs/05-interface-plan.md` for the selected design reference. Colors remain open for later review. See `docs/01-project-brief.md` and `docs/02-requirements.md` before implementing features.
