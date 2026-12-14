---
description: Phone/WhatsApp .env sanitization, Sellorax branding invariants, and Laravel cache-clearing rules.
---

# Support Config, Branding & Cache Hygiene

1. **Sanitize `.env` Phone Numbers for `wa.me/` and `tel:` Links**:
   - Never concatenate `91` directly with `env('SUPPORT_PHONE')` (e.g., `wa.me/91{{ env('SUPPORT_PHONE') }}`), because `.env` values may contain `+91`, spaces, or hyphens (which causes WhatsApp 404 errors).
   - Always strip non-digits first (`preg_replace('/[^0-9]/', '', (string)$rawPhone)`):
     - Normalize 10-digit numbers by prepending `91`; keep 12-digit numbers starting with `91` as-is for `https://wa.me/{$waPhone}` and `tel:{$waPhone}`.
     - Format display strings separately as `+91 XXXXX XXXXX`.

2. **Dynamic Support Configuration**:
   - Read support phone, email, operating hours, and Chennai address from `.env` (`SUPPORT_PHONE`, `SUPPORT_EMAIL`, `SUPPORT_HOURS`, `SUPPORT_ADDRESS`) rather than hardcoding them in Blade views.

3. **Official Branding**:
   - Always use **Sellorax** (`sellorax_logo.png` / `favicon.ico`) and `admin.sellorax@gmail.com`. Never reintroduce legacy names (`EasySell`, `Selsmart`, `Attero`).

4. **Post-Edit Verification**:
   - After modifying Blade views or `.env`, always run `php artisan view:clear` and `php artisan config:clear`, plus `php -l` on modified Blade templates.
