# TrueYe Gaming — Laravel

PS5 gaming lounge site. **Laravel 12 / PHP 8.2 (XAMPP) / Blade / Tailwind CSS v4 via Vite / SQLite.**

- Run: `php artisan serve --port=8000` (plus `npm run dev` for CSS changes, or `npm run build`).
- All custom CSS in `resources/css/app.css` must stay inside `@layer base` / `@layer components` — un-layered rules override Tailwind v4 utilities (native cascade layers) and break spacing.
- Tailwind v4 gradient utilities are `bg-linear-to-*` / `bg-radial` (not `bg-gradient-to-*`).
- The `consoles` table model is `App\Models\GameConsole` (`Console` clashes with PHP's reserved-ish naming).
- Site settings are a key-value `settings` table, cached 60s (`Setting::allAsArray()`), shared with every view as `$settings` via a view composer.
- Slot windows are derived from the `business_hours` setting in `App\Support\Slots`.
- Admin seeded login: admin@trueyegaming.com / trueye@123.
- App timezone is `Asia/Kolkata` (config/app.php) — do not revert to UTC, it breaks the open/closed business-hours logic.
- Production target: **Railway** (not Vercel — no official PHP/Laravel runtime there) with **Supabase Postgres** as the database. Deploy config lives in `railway.json`. See README's "Deploying to Railway with Supabase" section. Uploaded images (`storage/app/public`) need a Railway volume or they're lost on redeploy.
- No raw SQL anywhere in the app (query builder/Eloquent only) — this was verified deliberately to keep the codebase portable between SQLite (local) and Postgres (production).
