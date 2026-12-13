# 07 — Build Roadmap

Work through these stages in order. Keep the first working version small, then improve it.

## Stage 1: Confirm and prepare
- [ ] Confirm scope and assumptions with instructor if needed.
- [ ] Choose a hostel name and write fictional room descriptions.
- [ ] Sketch the public and admin screens.
- [ ] Set up local PHP/MySQL environment.

## Stage 2: Static interface
- [ ] Create the public page structure with HTML5.
- [ ] Add responsive CSS for phone and desktop.
- [ ] Add room-card and form styles.
- [ ] Add basic JavaScript date/form feedback.

## Stage 3: Database and rooms
- [ ] Create the database and planned tables.
- [ ] Add fictional sample rooms.
- [ ] Connect PHP to MySQL through PDO.
- [ ] Load room cards and details from the database.

## Stage 4: Reservation flow
- [ ] Build the reservation form.
- [ ] Validate input on the server.
- [ ] Check capacity and overlapping reservations.
- [ ] Save valid requests and display a reference code.

## Stage 5: Admin area
- [ ] Add admin sign-in/out and session checks.
- [ ] Add room management (CRUD/deactivation).
- [ ] Add reservation list/detail/status update.
- [ ] Re-check availability when approving.

## Stage 6: Polish and prepare presentation
- [ ] Check empty/error/success states.
- [ ] Check mobile layout and keyboard navigation.
- [ ] Review escaping, prepared statements, and password hashing.
- [ ] Prepare fictional demo data and presentation flow.

## Suggested build order by feature

Static pages → database connection → room list → reservation insert → admin login → room CRUD → reservation management → styling and final review.

## Keep the scope manageable

Complete every Must-have item before adding optional filters or extra visual effects. If time becomes short, keep the public booking flow and admin review flow complete, and remove optional features first.
