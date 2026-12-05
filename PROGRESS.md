# PROGRESS — Midad bookstore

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
- [ ] 2. Catalog, search and book page
- [ ] 3. Wishlist, cart and checkout (cash + demo card)
- [ ] 4. Orders and recommendations
- [ ] 5. Admin panel and roles
- [ ] 6. Images and seed data
- [ ] 7. Testing every flow
- [ ] 8. Arabic README and committee guide

## Notes
