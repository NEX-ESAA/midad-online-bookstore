# PROGRESS — Antika bookstore

Build log so work can resume after an interruption. Steps follow the approved plan.

## Environment
- PHP 8.4.23 (static build from static-php.dev, "bulk" flavor with intl + pdo_sqlite) at `~/.local/opt/php/php`, linked to `~/.local/bin/php` — installed without sudo because apt PHP was not available.
- Composer 2.11 at `~/.local/bin/composer` (installer signature verified).
- Node 22 / npm 9 (already on the machine). Database: SQLite (`database/database.sqlite`), same as balqis.

## Decisions (approved by the user)
- Same stack as balqis: Laravel 12, Breeze (Blade), Tailwind 3, Alpine.js, Vite, SQLite, `melbedran/multira` (localization), `melbedran/role-permession` (roles).
- Fortify and Sanctum left out: no two-factor login or API was requested.
- One `users` table. An admin is a user with `super_admin = true` or a role holding `admin.access`.
- No code copied from balqis (it has no license). Both melbedran packages are MIT.

## Steps
- [x] 1. Base install, RTL layout, database schema, models, controllers skeleton
- [x] 2. Catalog, search and book page
- [x] 3. Wishlist, cart and checkout (cash + demo card)
- [x] 4. Orders and recommendations
- [x] 5. Admin panel and roles
- [x] 6. Images and seed data
- [x] 7. Testing every flow
- [x] 8. Arabic README and committee guide

## Notes
- Multira `hideDefaultLocaleInURL = true` redirects `/en` back to `/` forever (the package compares against `app.locale`, which it has just changed). Using the package default instead: every page has a prefix, `/ar/...` or `/en/...`, and `/` redirects to `/ar` — same as balqis.
- Browser testing: the Playwright MCP needs Google Chrome in `/opt/google/chrome`, and Chromium cannot start its sandbox on this machine (AppArmor user-namespace restriction). Running it without the sandbox was not allowed, so testing used, as the user allowed:
  - 57 Laravel feature tests (`php artisan test`) covering every flow: search normalization, filters, cart, checkout (cash and card, declined card, stock running out), order cancellation and stock return, the admin status flow, reviews and moderation, wishlist, addresses, recommendations, permissions per role, deactivated accounts, both languages.
  - An HTTP crawl of 400 store pages in Arabic and English plus every image and script they load: no errors.
  - Firefox headless screenshots of the store and admin pages, checked by eye (RTL, fonts, covers).
- Feature tests boot the app on a `/ar` request (`tests/TestCase.php`), because Multira reads the locale from the URL while it registers routes.
- `composer run setup` was tested in a fresh clone: it installs, creates the SQLite file, seeds 78 books / 191 orders / 262 reviews / 15 users, links storage and builds assets. Running it again resets the database to the demo data.
- Books without an Open Library cover (45 of 78) have a generated cover and a demo ISBN under the 978-614 prefix with a valid check digit; they are sample values.
- The Arabic README and the committee guide (`docs/دليل-المشروع.md`) were written last. The guide explains the structure, tables and every feature, and ends with a 5-minute demo script.

## Change for Syria (2026-12-05, requested by the user)
- Font changed from IBM Plex Sans Arabic to Cairo (OFL, one variable file `public/fonts/Cairo.ttf`). The user did not pick a font, so the recommended option was used.
- Currency: new Syrian pound (ل.س / SYP, after the 1 Jan 2026 redenomination, 100 old = 1 new), no decimals. Book prices are converted in `database/tools/make_catalog.py` with one fixed rate (33 SYP per former SAR price, about 125 SYP per USD in mid-2026), rounded to 50. Shipping 500, free from 6,000.
- New category «أدب سوري» (syrian-literature, jasmine icon) with 12 Syrian books, appended at the end of the catalogue so Open Library indices stay stable. Generated covers redrawn with Cairo.
- Demo customers, cities, districts and phone numbers are now Syrian (09xxxxxxxx). Logins (emails) are unchanged. "مدى" (a Saudi card network) removed from the card label.

## Admin redesign (2026-12-05, requested by the user)
- The admin panel now follows the TailAdmin free dashboard template (MIT, github.com/TailAdmin/tailadmin-free-tailwind-dashboard-template). The template is Tailwind 4; its look was rebuilt in Blade with the project's Tailwind 3 (brand colors and shadows added to tailwind.config.js, admin-only styles scoped under `body.admin`). No template file was copied as-is.
- Added `apexcharts` (dual license: the free Community license covers education and organizations under $2M; a larger commercial store would need a paid license) for the dashboard charts. balqis has no charting library, and a chart is an addition, not a replacement for a balqis package. It is loaded only by the admin entry `resources/js/admin.js` (about 230 KB gzipped).
- `admin.js` starts Alpine itself after `charts.js`: importing `app.js` instead made the bundler start Alpine before the chart helpers existed.
- OrderSeeder adds 140 finished orders spread over the previous year (not for the demo customer), so the monthly chart has history.
- Dates use Carbon's `ar_SY` locale in Arabic, so months read "كانون الأول", not "ديسمبر".

## Rename to Antika and dark theme (2026-12-10, requested by the user)
- Store name is "Antika", shown in Latin letters in both languages. Demo logins moved to @antika.test, order numbers to AN-. Internal identifiers (config/midad.php, MidadCharts, the project folder) keep the old name; nothing user-visible does.
- Dark theme leaning burgundy: every palette in tailwind.config.js reads a CSS variable from resources/css/theme.css, and html.dark swaps the values, so no view needed dark: classes. Ink and brand have separate text and background variables (dark headers stay deep burgundy, text turns light). Toggle: <x-theme-toggle>, early script: <x-theme-script>; choice saved in localStorage, default follows the system. Charts read the same variables and redraw on theme change.
- Not themed: the roles & permissions pages (the package ships its own inline CSS).
- Seeder fix: Collection::shuffle() ignores its seed in Laravel 12, so seeded orders changed on every reseed; replaced with sortBy(mt_rand).

## Security fixes from the report review (2026-12-10)
- Codex reviewed the defense report against the code and found two real issues, now fixed and tested:
  - A payment form that failed validation flashed the card number and CVC into the (database) session as old input. `bootstrap/app.php` now lists them in `dontFlash`.
  - Multira's translation update/delete routes (`/multira/translations/...`) were open to anyone. The store does not use them, so `config/multira.php` now requires `auth` + `admin.access`.
- SQLite has no row locks, so `lockForUpdate` only protects concurrent checkouts on MySQL/PostgreSQL; the report says so.
