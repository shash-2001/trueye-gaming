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

## Deploying to Railway with Supabase (production)

This app runs on **Railway** (Laravel isn't supported on Vercel — no official PHP
runtime, and file uploads/sessions need a persistent filesystem that serverless
platforms don't provide) with **Supabase Postgres** as the database.

### 1. Create the Supabase project

1. Go to [supabase.com](https://supabase.com) → New Project.
2. Once it's ready, go to **Project Settings → Database → Connection string**
   and switch to **Session pooler** mode (works better with Railway than the
   direct connection).
3. Note the host, port, database, username, and password shown there.

### 2. Deploy to Railway

1. Go to [railway.app](https://railway.app) → New Project → **Deploy from GitHub repo**
   → select `shash-2001/trueye-gaming`.
2. Railway auto-detects Laravel and serves it via PHP-FPM + Caddy — no Dockerfile
   needed. Build and pre-deploy steps (migrations, `storage:link`, config caching)
   are already defined in `railway.json`, checked into this repo.
3. In the service's **Variables** tab, add:

   ```env
   APP_NAME="TrueYe Gaming"
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=                      # generate below
   APP_URL=https://your-app.up.railway.app
   APP_TIMEZONE=Asia/Kolkata

   DB_CONNECTION=pgsql
   DB_HOST=<from Supabase>
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=<from Supabase>
   DB_PASSWORD=<from Supabase>
   DB_SSLMODE=require

   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   LOG_CHANNEL=stderr
   LOG_LEVEL=info
   ```

   Generate `APP_KEY` locally first: `php artisan key:generate --show`, then
   paste the `base64:...` value in as `APP_KEY`.

4. **Add a persistent volume** (Railway service → Settings → Volumes) mounted
   at `/app/storage/app/public`. Without this, uploaded game/console cover
   images are lost on every redeploy — Railway's filesystem is ephemeral
   outside of mounted volumes.
5. Deploy. Railway runs the `preDeployCommand` from `railway.json`
   automatically, which runs migrations and seeds the schema on Supabase.
6. Seed initial data once, from your machine, pointed at the same `DB_*`
   values as Railway:
   ```bash
   php artisan db:seed --force
   ```

### 3. After first deploy

- Change the seeded admin password immediately (see **Admin login** above).
- Point your domain's DNS at Railway if using a custom domain, then set
  `APP_URL` to match.
