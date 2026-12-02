# Liwa Local Basket

Pre-order and festival-pickup platform for licensed Al Dhafra producers, with a
post-festival reorder channel. Built as a self-hostable Laravel monolith
(Blade + Tailwind + SQLite + Filament) per `docs/SRS.md`.

## Stack

- PHP 8.3+, Laravel 13, SQLite (PostgreSQL-ready schema)
- Filament 3 admin panel at `/admin`
- Tailwind CSS v4 via Vite
- English + Arabic (RTL) i18n foundation

## Setup

```sh
composer install
copy .env.example .env          # Windows; use cp on macOS/Linux
php artisan key:generate
php artisan filament:assets     # publish Filament admin CSS/JS
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

- Public site: `http://127.0.0.1:8000`
- Admin: `http://127.0.0.1:8000/admin`
  - Email: `admin@liwalocalbasket.ae`
  - Password: `password`

## What is implemented (scaffold)

- Full data model (SRS §6.1): producers, categories, products, pickup
  locations/slots, orders, order items, notification logs, campaigns, campaign
  events, audit logs.
- Filament resources for all admin-managed entities with filters, file uploads,
  and a dashboard stats widget (orders today, pending, total AED, active
  producers).
- Order actions: update status (with audit log), resend producer notification,
  anonymize, and CSV export (anonymized-aware).
- Pluggable notification channels (email / WhatsApp / Telegram) selected by
  `NOTIFICATION_CHANNEL`; queued `NotifyProducer` job with retry/backoff.
- Demo seed data: 3 fictional producers, 8 products across 4 categories, 2
  pickup locations, 6 slots (2 closed), 1 reorder campaign.

## Configuration

Copy the notification keys from `.env.example`:

```
NOTIFICATION_CHANNEL=email
WHATSAPP_ENDPOINT=
WHATSAPP_TOKEN=
TELEGRAM_BOT_TOKEN=
```

## Out of scope (MVP)

Online payments, delivery/cold-chain, producer self-service accounts, native
apps, real-time inventory/POS, perishable or unlicensed goods. See SRS §9.