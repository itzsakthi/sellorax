---
description: Mobile-first responsiveness, header width budget, and overflow prevention rules for Sellorax Blade views.
---

# Mobile Responsiveness & Layout Guardrails

1. **Prevent Horizontal Overflow & Unwanted Mobile Zoom**:
   - Keep `overflow-x: hidden !important; width: 100% !important; max-width: 100vw !important;` on both `html` and `body` in `resources/views/layouts/app.blade.php`.
   - Maintain `<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">`.

2. **Mobile Header Width Budget (`360px–375px`)**:
   - Never push the Cart icon or Login button off-screen on narrow phones.
   - Do not render redundant brand text next to the official Sellorax logo in the header when the logo already includes the wordmark.
   - Truncate the city selector pill (`max-w-[48px] xs:max-w-[70px] sm:max-w-[120px]`) and user profile label (`truncate`) on mobile.

3. **Floating Widgets & Negative-Offset Elements**:
   - Hide decorative elements with negative right offsets (e.g., `-right-6`, `-right-8`) on mobile (`hidden sm:flex`) so they do not bleed past card or viewport edges.
   - Render floating action buttons (such as WhatsApp) as compact circles (`w-12 h-12 rounded-full`) on mobile and expand to labeled pills only on `sm:` and above.

4. **Responsive Grids & Form Controls**:
   - Never use fixed multi-column grids like `grid-cols-3` without mobile breakpoints; use `grid-cols-1 sm:grid-cols-3` (or `grid-cols-2 sm:grid-cols-3`).
   - Add `min-w-0` to flex children containing `<input>` or long text so they shrink cleanly without expanding their container.
   - Style `<select>` dropdowns with `appearance-none pl-4 pr-12` and an explicit `pointer-events-none` chevron positioned with `pr-4` so the arrow never hugs the right border.
