# Hostel Room Reservation System — Project Foundation

**Course:** IMS-207 / IMS-301 Web Design and Internet Programming  
**Term:** 2026 Fall  
**Project type:** Individual dynamic website using PHP and MySQL  
**Prepared:** 13 December 2026

This package establishes the project scope and design before implementation. It contains planning documents only; the application has not been coded.

## Project in one sentence

A small hostel website where visitors can browse rooms and submit date-based reservation requests, while an administrator can manage rooms and review reservations.

## Start here

1. Read `01-project-brief.md` for the purpose, goals, and boundaries.
2. Use `02-requirements.md` as the feature checklist.
3. Follow `03-pages-and-user-flows.md` for the screens and journeys.
4. Use `04-data-model.md` when creating the MySQL tables.
5. Refer to `05-interface-plan.md` for the page layout and visual direction.
6. Apply `06-security-and-validation.md` while implementing forms, login, and database access.
7. Track progress with `07-build-roadmap.md` and prepare the class presentation with `08-demo-and-submission-checklist.md`.

## Planned technology

- HTML5 and CSS3 for page structure and appearance
- Responsive CSS layout (Flexbox or Grid)
- JavaScript for small client-side conveniences and form feedback
- PHP for server-side handling
- MySQL for persistent data
- PDO with prepared statements for database access
- PHP sessions for administrator sign-in

## Assumptions to confirm with the instructor

- A reservation is a request and does not require online payment.
- Guests may submit a reservation without creating an account.
- One administrator account is enough for the course project.
- Room availability is checked by date range; overlapping approved/pending reservations should not be offered as available.
- A single hostel with a small sample room list is in scope.

These assumptions keep the project achievable for the course. If the instructor gives different requirements, update the scope and data model before coding.
