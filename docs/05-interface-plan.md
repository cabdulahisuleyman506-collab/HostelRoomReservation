# 05 — Interface Plan

## Selected visual reference

Primary reference: [Hostel Booking Website by Sat Ghukasyan on Dribbble](https://dribbble.com/shots/26235580-Hostel-Booking-Website). Use it as inspiration for the hostel landing-page composition and overall visual character. The chosen color palette is provisional; review and adjust colors during the interface design stage. Do not reproduce the reference pixel-for-pixel.

## Visual direction

Keep the site welcoming, modern, and easy to scan. Use clear room cards, readable typography, responsive spacing, and visible booking actions. The exact colors, image treatment, and decorative details will be decided after the first interface draft.

## Shared page structure

1. Header with hostel wordmark/name and navigation.
2. Main content with one clear page title.
3. Footer with address/contact placeholders and a link to the admin sign-in page.
4. Consistent button styles and visible focus states.

## Suggested content blocks

### Home
- Hero: hostel name, one-sentence description, “Explore rooms” action.
- Three or four facility highlights.
- Featured rooms preview.
- Contact/location section with sample content.

### Room catalogue
- Page title and brief instruction.
- Responsive room cards: image/placeholder, room name, capacity, price per night, short description, details button.
- Optional small filter controls if time allows.

### Room details
- Room photo/placeholder and description.
- Capacity, price, and facilities in a compact facts area.
- Reservation action.

### Reservation form
- Selected room summary.
- Guest details grouped separately from stay dates.
- Labels, required markers, helper text for the date and request status.
- Clear submit and cancel/back actions.
- A visible notice that this form requests a reservation and does not take payment.

### Admin area
- Compact navigation and page heading.
- Status badges with both text and color (do not rely on color alone).
- Tables on desktop; card/list layout or horizontal handling on narrow screens.
- Confirm destructive or status-changing actions clearly.

## Accessibility and responsive basics

- Use semantic headings in order and real `<label>` associations for inputs.
- Ensure text contrast and keyboard-visible focus.
- Make buttons and links easy to tap on small screens.
- Do not communicate errors or status by color alone.
- Use descriptive alternative text for meaningful images; empty alt for decorative images.
