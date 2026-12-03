<div align="center">

# Liwa Local Basket

**Pre-order & festival-pickup platform for licensed Al Dhafra producers — with a post-festival reorder channel.**

A self-hostable Laravel monolith (Blade + Tailwind + SQLite/PostgreSQL + Filament), built per [`docs/SRS.md`](docs/SRS.md).

<p>
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="Filament" src="https://img.shields.io/badge/Filament-3-000000">
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Tailwind-v4-06B6D4?logo=tailwindcss&logoColor=white">
  <img alt="Tests" src="https://img.shields.io/badge/tests-56%20passing-brightgreen">
  <img alt="Static Analysis" src="https://img.shields.io/badge/PHPStan-level%205-blue">
  <img alt="License" src="https://img.shields.io/badge/license-MIT-green">
</p>

</div>

---

## Table of Contents

- [Overview](#overview)
- [Key Features](#key-features)
- [Architecture](#architecture-overview)
- [Tech Stack](#stack)
- [Prerequisites](#prerequisites)
- [Quick Start](#quick-start)
- [Development Workflow](#development-workflow)
- [Configuration](#configuration)
- [Security](#security-features)
- [API Endpoints](#api-endpoints-web-routes)
- [Admin Panel](#admin-panel-filament)
- [Feature Flags](#feature-flags-laravel-pennant)
- [Testing](#testing)
- [Deployment](#deployment)
- [Project Structure](#project-structure)
- [Contributing](#contributing)
- [License](#license)
- [References](#references)

---

## Overview

Liwa Local Basket lets licensed Al Dhafra producers pre-sell goods ahead of a festival, and lets customers pick up during the event. After the festival, a QR-driven **reorder channel** keeps the relationship alive with tracked campaigns and one-tap opt-out.

Highlights:

- **Guest-first checkout** — no account required; consent, phone, and pickup slot captured per order.
- **Server-authoritative totals** — prices are recalculated server-side; the client cannot tamper.
- **Privacy by design** — consent versioning, one-way anonymization, phone-hash opt-out, and PII-free exports.
- **Zero card data** — Stripe Hosted Checkout keeps the server out of PCI scope.
- **Arabic / RTL ready** — full i18n with locale switching and localized notifications.
- **Self-hostable & open** — open-source CI/CD (GitLab, Woodpecker, Renovate), no vendor lock-in.

---

## Key Features

| Area | Capabilities |
|------|--------------|
| **Ordering** | Session basket, guest checkout, server-side `OrderCalculator`, reference-gated confirmation |
| **Catalog** | Category landing pages + mega-menu, EN/AR search, producer + category filters, featured & related products |
| **Variants** | Per-product options (size/filling) with price ranges, variant-aware basket & order lines |
| **Producers** | Per-producer catalogs, "Our producers" showcase, pickup locations & slots, partnership-proof uploads |
| **Reorder** | QR source tracking, campaign landing pages, click/order analytics, phone-hash opt-out |
| **Privacy** | Consent versioning, `AnonymizeOrder`, anonymized-aware CSV export, audit logs |
| **Payments** | Stripe Hosted Checkout (optional), verified webhooks, no card data stored |
| **Discounts** | Promo codes (percent/fixed, min-total, expiry, usage caps) at basket & checkout |
| **Engagement** | Session wishlist, privacy-safe testimonials, festival countdown |
| **Admin** | Filament dashboard, validated status state machine, resend/anonymize/export actions |
| **Platform** | Feature flags (Pennant), structured JSON logging, health checks, rate limiting |

---

## Architecture Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                        Liwa Local Basket                        │
├─────────────────────────────────────────────────────────────────┤
│  Public (Guest)                                                 │
│  ├── /                    → Landing page                        │
│  ├── /catalog             → Product catalog (EN/AR, RTL)        │
│  ├── /basket              → Session-based basket                │
│  ├── /checkout            → Guest checkout (consent, phone, slot)│
│  ├── /orders/{ref}        → Reference-gated confirmation        │
│  ├── /qr/{slug}           → QR entry → catalog (source tracked) │
│  └── /reorder/{slug}      → Reorder campaign landing            │
├─────────────────────────────────────────────────────────────────┤
│  Admin (Filament)                                               │
│  ├── /admin               → Dashboard (stats, counts)           │
│  ├── Resources: Producers, Products, Slots, Orders, Campaigns  │
│  ├── Actions: Status + audit, Resend, Anonymize, Export        │
│  └── Partnership proof upload                                  │
├─────────────────────────────────────────────────────────────────┤
│  Core Services                                                  │
│  ├── OrderCalculator          → Server-side totals (no trust)  │
│  ├── PlaceOrder               → Transactional order placement  │
│  ├── AnonymizeOrder           → GDPR-style anonymization       │
│  ├── NotifyProducer (Job)     → Queued per-producer notifications│
│  ├── SendCampaign             → Reorder campaign dispatch      │
│  └── StripeGateway            → Hosted Checkout (no card data) │
├─────────────────────────────────────────────────────────────────┤
│  Infrastructure                                                 │
│  ├── SQLite (dev) / PostgreSQL (prod)                          │
│  ├── Redis: Sessions, Cache, Queue (recommended)               │
│  ├── Vite + Tailwind v4 + imagetools (AVIF/WebP/JPG)          │
│  ├── Laravel Pennant (feature flags)                           │
│  └── Structured JSON logging                                   │
└─────────────────────────────────────────────────────────────────┘
```

See [`docs/Architecture.md`](docs/Architecture.md) and [`docs/Decisions.md`](docs/Decisions.md) for details.

---

## Stack

| Layer | Technology |
|-------|------------|
| **Backend** | PHP 8.3+, Laravel 13 |
| **Admin** | Filament 3 |
| **Frontend** | Blade, Tailwind CSS v4, Vite 8 |
| **Database** | SQLite (dev), PostgreSQL-ready |
| **Queue/Cache** | Database (default), Redis (recommended) |
| **Payments** | Stripe Hosted Checkout (optional) |
| **Testing** | PHPUnit 12, 56 tests |
| **Static Analysis** | PHPStan / Larastan (level 5) |
| **Code Style** | Laravel Pint |

---

## Prerequisites

- **PHP 8.3+** with extensions: `intl`, `zip`, `bcmath`, `pdo`, `pdo_sqlite` (dev) / `pdo_pgsql` (prod)
- **Composer 2**
- **Node.js 20+** and npm
- **A database** — SQLite (zero-config dev) or PostgreSQL
- *(Optional)* **Redis** for sessions/cache/queue, **Docker** for the one-command setup

---

## Quick Start

```sh
# 1. Install dependencies
composer install
npm ci

# 2. Environment
copy .env.example .env          # Windows; use cp on macOS/Linux
php artisan key:generate

# 3. Database
php artisan migrate --seed

# 4. Build assets
npm run build

# 5. Run
php artisan serve               # http://127.0.0.1:8000
php artisan queue:work          # Notifications (separate terminal)
```

**Default Admin:**
- URL: `http://127.0.0.1:8000/admin`
- Email: `admin@liwalocalbasket.ae`
- Password: `password` (or `ADMIN_PASSWORD` env var)

> **Tip:** On macOS/Linux you can run `make setup` to do all of the above in one step.

---

## Development Workflow

### Make Commands
```sh
make install       # Install all dependencies
make setup         # Full project setup (install + env + migrate + seed + build)
make dev           # Start Laravel + Vite concurrently
make serve         # Start Laravel server only
make queue         # Start queue worker
make test          # Run all tests
make lint          # Run Pint + PHPStan
make security      # Composer + npm audit
make build         # Production build
make clean         # Clear all caches and artifacts
```

### Testing
```sh
php artisan test                    # All tests (56)
php artisan test --testsuite=Unit   # Unit tests
php artisan test --testsuite=Feature # Feature tests
```

### Code Quality
```sh
./vendor/bin/pint           # Fix style
./vendor/bin/pint --test    # Check style
./vendor/bin/phpstan analyse --memory-limit=256M  # Static analysis
```

---

## Configuration

### Required (Production)

| Variable | Description |
|----------|-------------|
| `APP_KEY` | Run `php artisan key:generate` |
| `ADMIN_PASSWORD` | **Required in production** - no default |
| `APP_ENV=production` | Enables secure cookies, HSTS |
| `APP_URL` | Canonical URL for emails, webhooks |

### Database
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=liwa_local_basket
DB_USERNAME=postgres
DB_PASSWORD=secret
```

### Redis (Recommended)
```env
SESSION_DRIVER=redis
CACHE_STORE=redis
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

### Notifications
```env
NOTIFICATION_CHANNEL=email          # email | whatsapp | telegram
WHATSAPP_ENDPOINT=https://...
WHATSAPP_TOKEN=...
TELEGRAM_BOT_TOKEN=...
```

### Stripe (Optional)
```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...     # From Stripe Dashboard → Webhooks
```

### Feature Flags (Laravel Pennant)
```env
# Flags are defined in PennantServiceProvider:
# stripe_payments, reorder_campaigns, customer_notifications,
# producer_portal, inventory_tracking, discount_codes
```

---

## Security Features

| Feature | Implementation |
|---------|----------------|
| **CSP / HSTS** | `SecurityHeaders` middleware |
| **Secure Cookies** | Auto-enabled in production |
| **CSRF** | All forms protected |
| **Server-side Totals** | `OrderCalculator` - client cannot tamper |
| **Stripe Hosted Checkout** | Zero card data on server |
| **Webhook Verification** | `Stripe-Signature` verified |
| **Consent Versioning** | Per-order `consent_given`, `consent_version`, `consent_at` |
| **Anonymization** | `AnonymizeOrder` action + anonymized-aware export |
| **Opt-out** | Phone-hash based, per campaign |
| **Audit Logs** | All status changes, exports, deletions |
| **Rate Limiting** | `throttle:5,1` on checkout, opt-out |
| **IDOR Protection** | Reference-gated order confirmation |
| **Mass Assignment** | `$fillable` on all models |

See [`docs/Security_issues.md`](docs/Security_issues.md) for threat models.

---

## API Endpoints (Web Routes)

| Method | URI | Controller | Description |
|--------|-----|------------|-------------|
| GET | `/` | `CatalogController@home` | Landing page (featured, categories, producers, testimonials, countdown) |
| GET | `/catalog` | `CatalogController@index` | Product catalog (search `q`, producer/category filters) |
| GET | `/catalog/category/{slug}` | `CatalogController@category` | Category landing page |
| GET | `/producers` | `CatalogController@producers` | Producers showcase |
| GET | `/catalog/{producer}` | `CatalogController@producer` | Producer catalog (+ related products) |
| GET | `/qr/{slug}` | `QrRedirectController@show` | QR entry → catalog |
| GET | `/reorder/{slug}` | `ReorderController@show` | Reorder landing |
| POST | `/reorder/{slug}/opt-out` | `ReorderController@optOut` | Opt-out (rate limited) |
| GET | `/wishlist` | `WishlistController@index` | Session wishlist |
| POST | `/wishlist/{product}` | `WishlistController@toggle` | Toggle wishlist item |
| GET | `/basket` | `BasketController@index` | View basket |
| POST | `/basket` | `BasketController@add` | Add to basket (`product_id`, optional `variant_id`) |
| POST | `/basket/discount` | `BasketController@applyDiscount` | Apply promo code |
| POST | `/basket/discount/remove` | `BasketController@removeDiscount` | Remove promo code |
| PATCH | `/basket/{key}` | `BasketController@update` | Update quantity (`key` = `product` or `product-variant`) |
| DELETE | `/basket/{key}` | `BasketController@destroy` | Remove item |
| GET | `/checkout` | `CheckoutController@create` | Checkout form |
| POST | `/checkout` | `CheckoutController@store` | Place order (rate limited) |
| GET | `/orders/{reference}` | `OrderConfirmationController@show` | Confirmation |
| POST | `/stripe/webhook` | `StripeWebhookController` | Stripe webhook |
| GET | `/checkout/payment/success` | - | Stripe success redirect |
| GET | `/checkout/payment/cancel` | - | Stripe cancel redirect |
| GET | `/locale/{code}` | - | Switch locale (en/ar) |
| GET | `/up` | - | Health check (Laravel default) |

---

## Admin Panel (Filament)

**Resources:**
- Producers, Categories, Products (with variant relation manager), Pickup Locations, Pickup Slots
- Orders (with Items relation manager)
- Campaigns, Notification Logs, Audit Logs, Opt-outs
- Discount Codes, Testimonials

**Order Actions:**
- **Update Status** → Validated transitions + audit log
- **Resend Notification** → Re-queues `NotifyProducer`
- **Anonymize** → GDPR-compliant, one-way
- **Export CSV** → Anonymized-aware (only `[anonymized]` for anonymized orders)

**Dashboard Stats:**
- Orders today, Pending orders, Total AED, Active producers, Failed notifications

---

## Feature Flags (Laravel Pennant)

| Flag | Default | Purpose |
|------|---------|---------|
| `stripe_payments` | `STRIPE_SECRET` set | Enable card payments |
| `reorder_campaigns` | `true` | Reorder landing + campaigns |
| `customer_notifications` | `false` | Email/SMS to customers |
| `producer_portal` | `false` | Producer self-service |
| `inventory_tracking` | `false` | Stock decrement on order |
| `discount_codes` | `true` | Coupon/promo system |

Check in code: `Feature::active('stripe_payments')` or Blade: `@feature('stripe_payments')`.

---

## Testing

```sh
# Run all tests
php artisan test

# With coverage (requires Xdebug)
php artisan test --coverage

# Specific test
php artisan test --filter=test_a_c2_3_1_order_created
```

**Test Suites:**
- **Unit** (`tests/Unit`) - Isolated unit tests
- **Feature** (`tests/Feature`) - HTTP, database, integration

**Acceptance Criteria Mapping:** Tests are annotated with `ACx.x.x` (acceptance criteria) and `Sx.x` (security tests) from SRS.

---

## Deployment

### Production Checklist
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `ADMIN_PASSWORD` set (strong)
- [ ] `APP_KEY` set
- [ ] HTTPS with valid TLS certificate
- [ ] Redis for sessions/cache/queue
- [ ] PostgreSQL with backups
- [ ] `STRIPE_WEBHOOK_SECRET` configured
- [ ] `LOG_CHANNEL=json` + log aggregation
- [ ] CSP nonces if inline scripts needed
- [ ] Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`

### CI/CD (Open Source)

| Platform | Config |
|----------|--------|
| **GitLab CI** | `.gitlab-ci.yml` |
| **Woodpecker CI** | `.woodpecker.yml` |
| **Renovate** | `renovate.json` (auto dependency updates) |
| **Local** | `Makefile` |

All use open-source tools - no GitHub Actions or Dependabot.

### Docker (Example)
```dockerfile
FROM php:8.3-fpm-alpine
RUN apk add --no-cache nginx supervisor postgresql-dev \
    && docker-php-ext-install pdo pdo_pgsql bcmath opcache
COPY . /var/www/html
WORKDIR /var/www/html
RUN composer install --no-dev --optimize-autoloader \
    && npm ci && npm run build \
    && php artisan config:cache && php artisan route:cache && php artisan view:cache
```

---

## Project Structure

```
app/
├── Actions/              # PlaceOrder, AnonymizeOrder, SendCampaign
├── Contracts/            # PaymentGateway, NotificationChannel
├── Filament/             # Admin resources (incl. DiscountCode, Testimonial, Variants), widgets, exports
├── Http/
│   ├── Controllers/      # Web controllers (Catalog, Basket, Checkout, Wishlist, Reorder, QR)
│   └── Middleware/       # SecurityHeaders, SetLocale
├── Jobs/                 # NotifyProducer (queued)
├── Models/               # Eloquent models + Concerns (state machine); ProductVariant, DiscountCode, Testimonial
├── Notifications/        # OrderConfirmationNotification
├── Payments/             # StripeGateway
├── Providers/            # PennantServiceProvider, Filament, App
└── Services/             # OrderCalculator (variants + discounts, shared logic)

database/
├── migrations/           # Schema + indexes
└── seeders/              # DatabaseSeeder (demo data)

tests/
├── Feature/              # 56 tests (AC + Security)
└── Unit/

docs/
├── SRS.md                # Software Requirements Spec
├── Architecture.md       # Technical architecture
├── Security_issues.md    # Threat models per sprint
├── Implementation.md     # Sprint-by-sprint implementation log
├── Operations.md         # Runbook, backup, incident response
├── Go_live_checklist.md  # Pre-flight checks
├── Demo_script.md        # ≤3 min demo
├── Test_execution.md     # T-01–T-15 execution record
├── evidence/
│   └── anonymized-orders.csv
└── partnership-proof/    # Producer agreements
```

---

## Troubleshooting / FAQ

| Symptom | Fix |
|---------|-----|
| `419 Page Expired` on forms | Clear sessions/cache: `php artisan cache:clear && php artisan config:clear` |
| Assets 404 in dev | Run `npm run dev` (Vite) or `npm run build` for production assets |
| Queue jobs not running | Start a worker: `php artisan queue:work` (or `make queue`) |
| Stripe webhook not firing | Use ngrok to expose the local server and set `STRIPE_WEBHOOK_SECRET` |
| Admin login fails | Confirm `ADMIN_PASSWORD` (or seeded `password`) and re-run `php artisan migrate --seed` |
| RTL layout not flipping | Use `/locale/ar` to switch to Arabic |

---

## Contributing

1. Fork & clone
2. Run `make setup`
3. Create feature branch: `git checkout -b feat/your-feature`
4. Make changes, run `make lint && make test`
5. Commit with conventional commits: `feat:`, `fix:`, `chore:`, `docs:`
6. Push and open PR

**Code Style:** PSR-12 via Laravel Pint. **Static Analysis:** PHPStan level 5.

---

## License

MIT License - see `LICENSE` file.

---

## References

- **SRS:** `docs/SRS.md`
- **Architecture:** `docs/Architecture.md`
- **Security:** `docs/Security_issues.md`
- **Decisions:** `docs/Decisions.md`
- **Implementation Log:** `docs/Implementation.md`
- **Operations:** `docs/Operations.md`