# 03 — Pages and User Flows

## Public pages

| Page | Purpose | Main actions |
|---|---|---|
| Home | Introduce hostel and direct visitors to rooms | Browse rooms |
| Rooms | List active rooms and key facts | Open room details |
| Room details | Show full room description, capacity, rate, facilities | Reserve this room |
| Reservation form | Collect stay and guest details | Submit request |
| Reservation result | Confirm success or explain a validation/availability problem | Return to rooms/home |

## Admin pages

| Page | Purpose | Access |
|---|---|---|
| Admin sign-in | Authenticate administrator | Public entry to protected area |
| Dashboard | Show summary and navigation | Signed-in admin only |
| Room management | List and manage rooms | Signed-in admin only |
| Add/edit room | Enter or update room details | Signed-in admin only |
| Reservation management | Review, filter, and update requests | Signed-in admin only |
| Reservation details | Inspect one request and change status | Signed-in admin only |

## Guest journey

1. Opens the home page.
2. Views the room catalogue and selects a room.
3. Chooses check-in/check-out dates and enters guest details.
4. The server validates the input and checks room capacity and date overlap.
5. If valid, the system stores a `pending` request and shows its reference number.
6. The administrator reviews the request and updates its status.

## Admin journey

1. Opens the admin sign-in page and authenticates.
2. Reviews dashboard and new reservation requests.
3. Opens a request, checks dates/capacity, then approves or rejects it.
4. When approving, the system checks for a conflicting active reservation again.
5. Updates room data as needed, then signs out.

## Navigation outline

Public navigation: **Home | Rooms | About/Contact** (About/Contact may be sections on Home).  
Admin navigation: **Dashboard | Rooms | Reservations | Sign out**.

## Page states to design

- Normal listing with records.
- Empty room list / no matching rooms.
- Empty reservation list.
- Form with validation errors.
- Reservation date conflict.
- Successful reservation request.
- Admin login error.
- Room saved / room update error.
- Reservation status update success / conflict.
