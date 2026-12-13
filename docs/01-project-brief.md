# 01 — Project Brief

## Working title

**Hostel Room Reservation System**

## Problem

A visitor needs a clear way to see what kinds of rooms a hostel offers and request a stay for selected dates. The hostel manager needs one place to review requests and keep room information current.

## Proposed solution

Build a responsive website with a public room catalogue and reservation form, backed by PHP and MySQL. Provide a protected admin area to manage rooms and reservation status.

## Goals

- Present hostel and room information clearly.
- Let a visitor submit a reservation request with check-in and check-out dates.
- Save room and reservation data in MySQL.
- Let an administrator view, approve, reject, and cancel reservation requests.
- Demonstrate HTML, CSS, basic JavaScript, PHP forms, MySQL, PDO, CRUD, sessions, and basic security.

## Intended users

1. **Guest:** browses rooms and submits a reservation request.
2. **Administrator:** signs in and manages room listings and reservation requests.

## Success criteria

- A visitor can find room details and submit a valid request.
- The system rejects invalid dates and prevents overlapping active bookings for the same room.
- A request is stored and can be found in the admin area.
- The administrator can update its status and manage room details.
- Pages work on both desktop and mobile widths.
- The student can explain the page flow, database tables, and PHP–MySQL connection in the presentation.

## Scope boundaries

### Included

- Public home, room list, room detail, reservation form, and confirmation screen.
- Admin login/logout, dashboard, room CRUD, and reservation review/status updates.
- Basic server-side validation, output escaping, PDO prepared statements, and session protection.
- Sample room data for demonstration.

### Not included in the first version

- Online payment, email/SMS delivery, multiple hostel branches, guest accounts, password reset, advanced analytics, or a mobile app.
- A production deployment or real customer data.

## Course alignment

The project applies HTML5, CSS layout and responsive design, JavaScript essentials, PHP syntax and form handling, MySQL/SQL, PHP PDO CRUD, sessions, cookies, and basic XSS prevention from the course outline.
