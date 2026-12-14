# Project Handoff — Sellorax (`easy_sell` & `admin_portal`)

## 1. Current Progress

- **Branding & Favicons**:
  - Updated favicons (`sellorax_logo.png`, `favicon.ico`, `apple-touch-icon`) across `easy_sell` and `admin_portal`.
- **Footer, Contact & `.env` Support Config**:
  - Added `SUPPORT_PHONE`, `SUPPORT_EMAIL`, `SUPPORT_HOURS` (`Mon - Sun: 10:00 AM - 7:00 PM (All 7 Days Open)`), and `SUPPORT_ADDRESS` (`No. 42, Mount Road, Anna Salai, Little Mount, Guindy, Chennai, Tamil Nadu 600032`) to both `easy_sell/.env` and `admin_portal/.env`.
  - Added Facebook, Instagram, and LinkedIn icon buttons with distinct brand hover styles in the `easy_sell` footer.
  - Replaced the floating "Need Assistance?" link with a WhatsApp button and fixed the `404` URL bug caused by `SUPPORT_PHONE` containing `+91` and spaces (`wa.me/918248791482` now renders cleanly).
- **Service Request Dropdowns**:
  - Added right-side padding (`appearance-none pl-4 pr-12`) and an explicit chevron (`pr-4`) to `#applianceSelect` and `#issueSelect` in `easy_sell/resources/views/pages/service-request.blade.php`.
- **Mobile Responsiveness Fixes**:
  - Locked mobile viewport and prevented horizontal overflow on `html`/`body` in `easy_sell` and `admin_portal`.
  - Compacted the mobile header in `easy_sell` (removed duplicate `"Sellorax"` text next to the logo, truncated city pill and username) so the Cart icon stays inside `360px–375px` viewports.
  - Hid the desktop negative-offset floating badge (`-right-8`) on mobile, made the mobile WhatsApp button a compact circle (`w-12 h-12`), and converted fixed `grid-cols-3` trust/feature rows to `grid-cols-1 sm:grid-cols-3`.
- **Workspace Rules**:
  - Saved project-only rules in `easy_sell/.agent/rules/mobile-responsiveness.md` and `easy_sell/.agent/rules/support-config-and-branding.md`.

---

## 2. Recently Modified Files

### `easy_sell` (`c:\Users\Raja\Documents\antigravity\easy_sell`)
- `.env` — Added `SUPPORT_PHONE`, `SUPPORT_EMAIL`, `SUPPORT_HOURS`, `SUPPORT_ADDRESS`.
- `public/favicon.ico`, `public/favicon.png` — Copied from `sellorax_logo.png`.
- `resources/views/layouts/app.blade.php` — Added favicon tags, viewport lock, `html`/`body` `overflow-x: hidden`, compact mobile header, footer social icons & `.env` support block, sanitized `$waPhone`/`$displayPhone`, and mobile-compact floating WhatsApp + scroll-to-top buttons.
- `resources/views/pages/home.blade.php` — Made search bar flex-shrink (`min-w-0`), converted feature badges to `grid-cols-1 sm:grid-cols-3`, and hid `-right-8` floating hero badge on mobile (`hidden sm:flex`).
- `resources/views/pages/sell-scrap.blade.php` — Converted trust badges bar to `grid-cols-1 sm:grid-cols-3`.
- `resources/views/pages/service-request.blade.php` — Added `appearance-none pl-4 pr-12` and chevron wrapper to `#applianceSelect` and `#issueSelect`.
- `resources/views/pages/contact-us.blade.php` — Wired phone, WhatsApp (`$waPhone`), email, hours, and Chennai address to `.env` with digit sanitization.
- `.agent/rules/mobile-responsiveness.md` & `.agent/rules/support-config-and-branding.md` — Project-specific workspace rules.

### `admin_portal` (`c:\Users\Raja\Documents\antigravity\admin_portal`)
- `.env` — Added `SUPPORT_PHONE`, `SUPPORT_EMAIL`, `SUPPORT_HOURS`, `SUPPORT_ADDRESS`.
- `public/favicon.ico`, `public/favicon.png` — Copied from `sellorax_logo.png`.
- `resources/views/layouts/admin.blade.php` — Added favicon tags, mobile viewport lock, and `html`/`body` `overflow-x: hidden`.
- `resources/views/admin/login.blade.php` — Added favicon tags.
- `resources/views/layouts/app.blade.php` — Added favicon tags.

---

## 3. Open Issues & Notes

1. **Duplicate/Unused Storefront Views in `admin_portal` (Verified Dead)**:
   - Checked `admin_portal/routes/web.php`: all routes point exclusively to `AdminAuthController` and `AdminController`. `PageController.php`, `admin_portal/resources/views/layouts/app.blade.php`, and `admin_portal/resources/views/pages/*` (including `contact-us.blade.php`) are unused dead files and can be removed whenever desired.
2. **Live Browser Verification (Completed)**:
   - Verified `http://127.0.0.1:8000` at `375x667` and `390x844` across `/`, `/service-request`, `/buy-product`, `/sell-scrap`, `/cart`, and `/contact-us`:
     - Zero horizontal overflow (`369px` content width on `375px` viewport; `384px` on `390px`), Cart icon fully inside header (`x: 327..361` at `375px`), floating WhatsApp circle (`48x48`) clears hero CTAs, and WhatsApp `href` resolves to `https://wa.me/918248791482?...` without a 404.
     - Fixed `#issueSelect` placeholder wrapping on `375px` mobile (`-- Select Appliance First --`, now `46px` height matching `#applianceSelect`) and added explicit vendor-prefixed `appearance: none` CSS for `select.appearance-none` in `layouts/app.blade.php`.
     - Note: In the headless browser webview, native `<select>` triangles (`▼`) still rendered alongside the custom `keyboard_arrow_down` chevron despite `appearance: none !important`; worth spot-checking on a real mobile device/Chrome if you want to keep custom chevrons vs. native arrows.

---

## 4. Exact Next Task

1. Spot-check `/service-request` dropdowns in a real mobile browser (iOS Safari / Android Chrome) to confirm whether the native `<select>` arrow is hidden by `appearance: none`; if not, consider removing the custom `keyboard_arrow_down` overlay in `service-request.blade.php`.
2. Optionally delete the unused storefront files in `admin_portal` (`PageController.php`, `resources/views/layouts/app.blade.php`, `resources/views/pages/*`).
