# 02 — Requirements and Feature Checklist

## Guest-facing requirements

### G-01: Home page
Show the hostel name, a short introduction, key facilities, and a clear link to view rooms.

### G-02: Room catalogue
Show each active room with its name/type, capacity, price per night, short description, and a link to details. A simple filter by capacity or room type is optional.

### G-03: Room details
Show room information and an action to start a reservation request.

### G-04: Reservation form
Collect guest full name, email, phone (optional if the instructor allows), check-in date, check-out date, guest count, and selected room. Explain that sending the form creates a request, not a confirmed paid booking.

### G-05: Form validation
Require the necessary fields, validate email format, ensure check-out is after check-in, and ensure guest count does not exceed room capacity. Repeat validation on the server, even if JavaScript validation is used.

### G-06: Availability check
Before saving a request, check whether the selected room has an overlapping reservation with a blocking status. Define blocking statuses consistently (recommended: `pending` and `approved`). If there is a conflict, show a clear message and do not create the request.

### G-07: Confirmation
After a successful submission, display a reference number and a plain explanation of the next step. Do not expose other guests' information.

## Administrator requirements

### A-01: Sign in and sign out
Allow the administrator to sign in with a username/email and password. Keep protected pages behind a session check; provide logout.

### A-02: Dashboard
Show a small summary of rooms and reservation requests, plus links to manage them.

### A-03: Manage rooms (CRUD)
Create, view, edit, activate/deactivate, and delete a room when it has no linked reservation records. Prefer deactivation over deletion if history exists.

### A-04: Manage reservations
List requests and show the guest, room, dates, guest count, creation date, and status. Allow status changes to approved, rejected, or cancelled. Re-check availability when approving.

### A-05: Search/filter
Filter reservation list by status and optionally search by reference number or guest name.

## Quality requirements

- Responsive and readable on phone and desktop.
- Consistent navigation, buttons, labels, and feedback messages.
- Use meaningful HTML5 elements and labels for form controls.
- Show validation errors near the relevant form and preserve safe entered values where practical.
- Use PDO prepared statements for user-provided values.
- Escape database/user content before displaying it in HTML.
- Never store a plain-text admin password in the database; store a password hash.
- Use clear empty states (for example, “No reservations found”).

## Priority

**Must have:** home, room catalogue/details, request form, MySQL persistence, admin login, room CRUD, reservation list/status update, validation, overlap check.  
**Should have:** status/search filters, polished mobile layout, friendly confirmation.  
**Could have:** room-type filter, sample room photos, basic dashboard counts.  
**Out of scope:** payment, guest accounts, email automation.

## Acceptance checklist

- [ ] A visitor can view available room information.
- [ ] Invalid dates and over-capacity requests are rejected.
- [ ] An overlapping request for the same room is blocked.
- [ ] A valid request is saved and receives a unique reference.
- [ ] Admin pages require a signed-in session.
- [ ] Admin can add/edit/deactivate rooms.
- [ ] Admin can review and update reservation status.
- [ ] Stored text is displayed safely and database inputs use prepared statements.
