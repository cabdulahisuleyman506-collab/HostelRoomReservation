# 04 — Data Model (Design Only)

This document defines the intended tables and fields. It is a planning specification, not executable SQL.

## Entity relationship summary

- One **room** can have many **reservations** over time.
- Each **reservation** belongs to one room.
- The course version has one or a few **admin** accounts; admins manage rooms and reservations.

## Table: `rooms`

| Field | Suggested type | Rules / purpose |
|---|---|---|
| `id` | INT | Primary key, auto-increment |
| `name` | VARCHAR(100) | Required display name (e.g. “Twin Room”) |
| `room_type` | VARCHAR(50) | Required category |
| `description` | TEXT | Room details |
| `capacity` | TINYINT UNSIGNED | Required, minimum 1 |
| `price_per_night` | DECIMAL(10,2) | Required, non-negative |
| `image_path` | VARCHAR(255) | Optional local image path; no upload feature required |
| `is_active` | BOOLEAN | Whether public visitors can request it |
| `created_at` | DATETIME | Creation timestamp |
| `updated_at` | DATETIME | Last update timestamp |

## Table: `reservations`

| Field | Suggested type | Rules / purpose |
|---|---|---|
| `id` | INT | Primary key, auto-increment |
| `reference_code` | VARCHAR(20) | Unique, non-guessable-looking display reference (not an auth secret) |
| `room_id` | INT | Required foreign key to `rooms.id` |
| `guest_name` | VARCHAR(120) | Required |
| `guest_email` | VARCHAR(190) | Required, validated email |
| `guest_phone` | VARCHAR(30) | Optional |
| `check_in` | DATE | Required |
| `check_out` | DATE | Required and later than check-in |
| `guest_count` | TINYINT UNSIGNED | Required, at least 1 and within room capacity |
| `status` | ENUM or VARCHAR(20) | `pending`, `approved`, `rejected`, `cancelled` |
| `special_request` | VARCHAR(500) | Optional; keep short and display safely |
| `created_at` | DATETIME | Request timestamp |
| `updated_at` | DATETIME | Last status/edit timestamp |

## Table: `admins`

| Field | Suggested type | Rules / purpose |
|---|---|---|
| `id` | INT | Primary key, auto-increment |
| `username` | VARCHAR(80) | Required, unique |
| `password_hash` | VARCHAR(255) | Required; store PHP password hash only |
| `created_at` | DATETIME | Creation timestamp |

## Relationships and indexes

- `reservations.room_id` references `rooms.id`.
- Add an index on `reservations.room_id`, `reservations.status`, and the date fields used in availability checks.
- Make `reservations.reference_code` unique.
- Avoid deleting a room with reservation history; mark it inactive instead.

## Date-overlap rule

For a requested stay `[new_check_in, new_check_out)`, an existing reservation conflicts when its status is `pending` or `approved` and:

`existing.check_in < new_check_out` AND `existing.check_out > new_check_in`

This treats check-out day as the day the room becomes free. Re-check the rule during admin approval.

## Example status meanings

- `pending`: submitted; awaits admin review; blocks another request in this course-project design.
- `approved`: accepted; blocks another request.
- `rejected`: declined; does not block.
- `cancelled`: cancelled; does not block.

If the instructor prefers pending requests not to block availability, change this rule consistently in the public form and admin approval logic.
