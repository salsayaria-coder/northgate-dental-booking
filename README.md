# Northgate Dental — appointment booking demo

A small but complete Laravel application for a **fictional** dental clinic: a public marketing site, a working appointment booking system backed by MySQL, and an authenticated admin panel for managing bookings.

> **Portfolio demo.** Northgate Dental is not a real business — every name, address, phone number and testimonial is fictional. The project exists to demonstrate full-stack Laravel skills: Blade, Eloquent, migrations, server-side validation, auth, Tailwind and Docker.

## Screenshots

| Landing page | Admin panel |
| --- | --- |
| ![Landing page](docs/screenshots/landing-desktop.png) | ![Admin panel](docs/screenshots/admin-desktop.png) |

| Booking confirmed | Mobile |
| --- | --- |
| ![Booking confirmation](docs/screenshots/booking-confirmed.png) | ![Mobile landing page](docs/screenshots/mobile-menu.png) |

## Stack

- **Laravel 13** (PHP 8.4) with Blade templates and Eloquent ORM
- **Laravel Breeze** for authentication (admin area only)
- **Tailwind CSS 3** compiled via **Vite**, with the brand palette and Nunito Sans defined in `tailwind.config.js`
- **MySQL 8.4** with migrations and seeders
- **Docker**: PHP-FPM + nginx + MySQL via `docker-compose.yml`
- Inline **Lucide** SVG icons through a single Blade component (`<x-icon>`), no icon library

## Features

**Public site** — one scrolling landing page: sticky anchor nav, hero, services grid, dentist cards, trust strip, testimonials, booking form, contact block with click-to-call, footer.

**Booking system** — the form posts to `AppointmentController`; all validation is server-side in `app/Http/Requests/StoreAppointmentRequest.php`:

- required fields, valid email, phone format
- date must be today or later
- time must fall inside clinic hours *for that weekday* (Mon–Fri 8:00–18:00, Sat 9:00–14:00, closed Sunday)
- service must be one of the six listed services (single source of truth: `Appointment::SERVICES`)

On success the appointment is saved and a friendly flash confirmation is shown; on failure the form re-renders with old input preserved and per-field error messages (with `aria-invalid` states). The controller is structured so a confirmation email/notification can be added later.

**Admin panel** (`/admin`, auth-protected) — status count summary, all appointments newest-first, one-click status updates (pending → confirmed → completed / cancelled) and delete with confirmation. Fully responsive, table scrolls horizontally on small screens.

## Running it (Docker)

Prerequisites: Docker with Compose. Nothing else — PHP, Composer and Node all run in containers.

```bash
git clone https://github.com/salsayaria-coder/northgate-dental-booking.git
cd northgate-dental-booking

# 1. Environment (defaults already match docker-compose.yml)
cp .env.example .env

# 2. Build and start PHP-FPM, nginx and MySQL
docker compose up -d --build

# 3. Install PHP dependencies and generate the app key
docker compose exec app composer install
docker compose exec app php artisan key:generate

# 4. Build the frontend assets (one-shot Node container)
docker compose run --rm node sh -c "npm install && npm run build"

# 5. Create the schema and seed demo data
docker compose exec app php artisan migrate --seed
```

Then open **http://localhost:8080**.

### Admin login (seeded)

| Email | Password |
| --- | --- |
| `admin@northgate.test` | `password` |

The seeder also creates six demo appointments (dates relative to today) so the admin panel has data on first run.

### Useful commands

```bash
docker compose down          # stop the stack
docker compose down -v       # stop and wipe the database
docker compose exec app php artisan migrate:fresh --seed   # reset demo data
```

## Project tour

| Path | What it is |
| --- | --- |
| `app/Models/Appointment.php` | Model + the canonical `SERVICES`, `STATUSES` and `OPENING_HOURS` lists |
| `app/Http/Requests/StoreAppointmentRequest.php` | All booking validation, incl. the opening-hours cross-check |
| `app/Http/Controllers/AppointmentController.php` | Public booking submission |
| `app/Http/Controllers/Admin/AppointmentAdminController.php` | Admin list / status update / delete |
| `resources/views/home.blade.php` + `resources/views/partials/` | Landing page sections |
| `resources/views/admin/appointments/index.blade.php` | Admin dashboard |
| `resources/views/components/icon.blade.php` | Inline Lucide icons |
| `database/migrations/…_create_appointments_table.php` | Appointments schema |
| `database/seeders/` | Admin user + demo appointments |
| `docker/nginx/default.conf`, `Dockerfile`, `docker-compose.yml` | Docker setup |

## License

MIT — see the [Laravel framework license](https://opensource.org/licenses/MIT). Demo content is fictional.
