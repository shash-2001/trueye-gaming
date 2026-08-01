# TrueYe Gaming — Premium PS5 Gaming Lounge Website

Full-stack gaming lounge website built with **Laravel 12 + PHP 8.2 + Blade + Tailwind CSS v4**.

## Features

- **Live slot board** — public booking page auto-refreshes every 10 seconds
- **Admin panel** — manage slots, consoles, games, pricing, enquiries, FAQs, reviews, and site settings
- **Enquiry form** — customers send booking enquiries; they appear instantly in the admin panel
- **Booking overlap protection** — the slot manager rejects double-bookings
- **SQLite by default** — zero database setup; switch to MySQL by editing `.env`

## Running locally

```bash
composer install
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

- Public site: http://localhost:8000
- Admin panel: http://localhost:8000/admin

## Admin login

Seeded credentials (change the password after first login):

- Email: `admin@trueyegaming.com`
- Password: `trueye@123`

To change the password:

```bash
php artisan tinker --execute="App\Models\User::where('email','admin@trueyegaming.com')->update(['password' => bcrypt('YOUR-NEW-PASSWORD')]);"
```

## Pricing logic

| Players | Rate |
|---------|------|
| 1 player | ₹150/hour/person |
| 2 players | ₹300/hour (₹150 each) |
| 3 players | ₹400/hour flat |
| 4 players | ₹500/hour flat |

Editable from **Admin → Pricing** with no code changes. Business info, hours, and
hero text are editable from **Admin → Settings**.

## Development

```bash
npm run dev        # Vite dev server (hot CSS reload) — run alongside artisan serve
php artisan serve  # PHP dev server on port 8000
```

## Switching to MySQL

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=trueye
DB_USERNAME=root
DB_PASSWORD=
```

Then run `php artisan migrate --seed` again.
