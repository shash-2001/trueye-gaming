# TrueYe Gaming — Laravel

PS5 gaming lounge site. **Laravel 12 / PHP 8.2 (XAMPP) / Blade / Tailwind CSS v4 via Vite / SQLite.**

- Run: `php artisan serve --port=8000` (plus `npm run dev` for CSS changes, or `npm run build`).
- All custom CSS in `resources/css/app.css` must stay inside `@layer base` / `@layer components` — un-layered rules override Tailwind v4 utilities (native cascade layers) and break spacing.
- Tailwind v4 gradient utilities are `bg-linear-to-*` / `bg-radial` (not `bg-gradient-to-*`).
- The `consoles` table model is `App\Models\GameConsole` (`Console` clashes with PHP's reserved-ish naming).
- Site settings are a key-value `settings` table, cached 60s (`Setting::allAsArray()`), shared with every view as `$settings` via a view composer.
- Slot windows are derived from the `business_hours` setting in `App\Support\Slots`.
- Admin seeded login: admin@trueyegaming.com / trueye@123.
