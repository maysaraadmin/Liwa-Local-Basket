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

## What is implemented

- Full data model (SRS §6.1): producers, categories, products, pickup
  locations/slots, orders, order items, notification logs, campaigns, campaign
  events, audit logs.
- Public bilingual catalog (EN/AR, RTL) with producer/category filters, basket,
  and guest checkout with consent, UAE phone normalization, server-side totals,
  and one-time idempotency token.
- Pickup slot selection (closed/full excluded), QR entry point, and reference-gated
  confirmation with full pickup details.
- Filament admin: producers, products, slots, orders, campaigns, notification logs;
  dashboard counts (orders today, pending, total AED, active producers, failed
  notifications); order actions (status + audit, resend notification, anonymize,
  anonymized-aware CSV export); producer **partnership proof** upload.
- Pluggable notification channels (email / WhatsApp / Telegram) selected by
  `NOTIFICATION_CHANNEL`; queued `NotifyProducer` job with retry/backoff.
- Post-festival reorder campaigns with trackable links, click/order events, and
  phone-hash opt-out.
- Optional online card payment via **Stripe hosted Checkout** (no card data stored;
  signature-verified webhook). Card is optional — cash/transfer at pickup is default.
- Demo seed data: 3 fictional producers (with partnership proof), 8 products across
  4 categories, 2 pickup locations, 6 slots (2 closed), 1 reorder campaign.

## Submission evidence

- Partnership proof: `docs/partnership-proof/`
- Anonymized evidence export: `docs/evidence/anonymized-orders.csv`
- Test execution record (T-01–T-15): `docs/Test_execution.md`
- Demo script (≤3 min): `docs/Demo_script.md`

## Configuration

Copy the notification keys from `.env.example`:

```
NOTIFICATION_CHANNEL=email
WHATSAPP_ENDPOINT=
WHATSAPP_TOKEN=
TELEGRAM_BOT_TOKEN=
```

For online card payments (optional), set:

```
STRIPE_KEY=
STRIPE_SECRET=
STRIPE_WEBHOOK_SECRET=
```

## Out of scope (MVP)

Delivery/cold-chain, producer self-service accounts, native apps, real-time
inventory/POS, perishable or unlicensed goods. Online payments were originally
out of scope (D-003) and are now an optional method via Stripe (D-006). See
SRS §9 and `docs/Decisions.md`.