# Haven Hostel design package

The design preview is in `public/design-preview/`. Haven Hostel is a sample brand. Property details, rates and generated interior images are illustrative.

## Open the preview

Open `public/design-preview/index.html` in a browser for the home page. Open `public/design-preview/design-system.html` for colors, typography, components, states and links to all pages.

For consistent browser storage, serve the folder locally from the project root:

```bash
python -m http.server 8000 --directory public/design-preview
```

Then open http://localhost:8000. If Python is unavailable, use your PHP installation:

```bash
php -S localhost:8000 -t public
```

Open http://localhost:8000/design-preview/.

## Pages

- Home, room catalogue and filters
- Four individual room details
- Reservation request form and confirmation
- About and contact
- Admin sign-in, dashboard, room inventory and editor
- Reservation list, filters and request details
- Design system and component/state gallery

## Design files

- `public/design-preview/assets/css/design.css` contains the visual tokens, components and responsive styles.
- `public/design-preview/assets/js/design.js` contains preview interactions.
- `public/design-preview/assets/images/` contains local WebP imagery.
- `design/build.py` generates the HTML pages and sample room data with Python standard library only.
- `public/design-preview/assets/rooms.json` contains the generated sample room data.

Edit room content and page templates in `design/build.py`, then run `python design/build.py`. Edit CSS and JavaScript directly in the assets folder.

## Integration boundary

This is a front-end design preview. Booking requests are not sent or stored in MySQL. Admin sign-in is a visual demonstration, with no authentication or security boundary. Demo room and request changes use browser session storage when available. They do not update the PHP application or database. Do not enter real credentials or personal data.

The original PHP/MySQL foundation remains in place. The preview is separate until its pages are integrated with PHP controllers, PDO, sessions, validation and CSRF protection. The production app entry point remains `public/index.php`.

## Visual direction

Inspired by [Hostel Booking Website by Sat Ghukasyan](https://dribbble.com/shots/26235580-Hostel-Booking-Website). The palette uses deep teal, warm ivory and neutral surfaces, with original sample branding and generated imagery. No third-party fonts or CDN requests are required.

Use Georgia for editorial headings and a system sans-serif for interface text. Cards use 20px corners, subtle borders, room photography and pill-shaped actions. Desktop layouts use a three-column room grid. Tablet uses two columns and phones use one. Focus indicators, reduced motion, labels and keyboard navigation are supported.
