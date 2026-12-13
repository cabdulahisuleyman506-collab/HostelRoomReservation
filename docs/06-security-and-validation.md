# 06 — Security and Validation Notes

These are course-level safeguards to plan for, not a claim that the site is production-ready.

## Input validation

- Validate all required fields on the server.
- Validate email format, date ordering, guest count, capacity, and active room status.
- Treat browser-side JavaScript checks as a convenience only; users can bypass them.
- Limit text lengths to the database field sizes.

## Database safety

- Use PDO and prepared statements for queries containing values from forms or URLs.
- Keep connection settings out of public pages and do not commit real credentials to a public repository.
- Use foreign keys for room/reservation relationships.

## Output safety (XSS)

- Escape dynamic content when inserting it into HTML, using the appropriate HTML escaping function and UTF-8 encoding.
- Do not trust guest names, descriptions, special requests, or query-string values.

## Admin authentication and sessions

- Store a password hash created with PHP's password hashing functions; verify it with the matching verification function.
- Regenerate the session ID after successful sign-in.
- Check the session on every admin page/action.
- Clear/destroy the session on logout.
- Do not reveal whether a username or password alone was incorrect; show a general sign-in error.

## Reservation consistency

- Re-check room activity, capacity, and date overlap on the server immediately before insert/update.
- Re-check availability when a pending request is approved.
- Do not expose reservation details to public users other than the newly created confirmation.

## Demonstration data

Use fictional names, addresses, and contact details in screenshots and presentations. Do not place real passwords or real guest information in the project package.
