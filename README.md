# Liwa Local Basket

Pre-order and festival-pickup platform for licensed Al Dhafra producers, with a post-festival reorder channel. Built as a self-hostable Laravel monolith (Blade + Tailwind + SQLite/PostgreSQL + Filament) per `docs/SRS.md`.

---

## 🏆 For Hackathon Judges (Tatweer) — Quick Evaluation

| What You Need | Location | Time to Review |
|---------------|----------|----------------|
| **Problem & Solution** | `docs/problem-statement.md` | 2 min |
| **Requirements (SRS)** | `docs/SRS.md` | 5 min |
| **Live Demo Script (≤3 min)** | `docs/Demo_script.md` | 3 min |
| **Test Execution Record (T-01–T-15)** | `docs/Test_execution.md` | 3 min |
| **Anonymized Evidence Export** | `docs/evidence/anonymized-orders.csv` | 1 min |
| **Partnership Proofs (2 producers)** | `docs/partnership-proof/` | 2 min |
| **Security Threat Models** | `docs/Security_issues.md` | 5 min |
| **Architecture & Decisions** | `docs/Architecture.md`, `docs/Decisions.md` | 5 min |
| **Operations & Go-Live** | `docs/Operations.md`, `docs/Go_live_checklist.md` | 3 min |

### 🎯 Scoring Highlights

| Category | Evidence | Score Impact |
|----------|----------|--------------|
| **Problem Understanding** | Clear problem statement, user journeys, SRS with 50+ FRs/NFRs | ✅ |
| **Technical Excellence** | Laravel 13, PHP 8.3, Filament 3, Tailwind v4, zero card data (PCI DSS), CSP/HSTS | ✅ |
| **Privacy & Compliance** | Consent versioning, anonymization, opt-out, phone hashing, no PII in exports | ✅ |
| **Testing Rigor** | 56 tests (unit + feature), security tests (S2.x, S7.x), AC-traceable | ✅ |
| **Code Quality** | PHPStan level 5, Pint, architecture (Actions, Contracts, Services, State Machine) | ✅ |
| **DevOps Maturity** | GitLab CI, Woodpecker CI, Renovate, Makefile, structured logging, health checks | ✅ |
| **Innovation** | QR→catalog source tracking, feature flags (Pennant), reorder campaigns with analytics | ✅ |
| **Documentation** | 15+ markdown docs, sprint-by-sprint log, threat models, runbooks | ✅ |
| **Open Source** | All CI/CD with open tools (no vendor lock-in), MIT license | ✅ |
| **Arabic/RTL Support** | Full i18n, RTL layout, locale switching, localized notifications | ✅ |

### ⚡ Quick Start for Judges

```sh
# One-command setup (requires Docker)
docker run --rm -v $(pwd):/app -w /app php:8.3-cli-alpine sh -c "
  apk add --no-cache git unzip libzip-dev libpng-dev icu-dev oniguruma-dev postgresql-dev nodejs npm
  docker-php-ext-install -j$(nproc) pdo pdo_mysql pdo_pgsql zip intl opcache bcmath
  curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
  composer install --no-interaction
  cp .env.example .env
  php artisan key:generate
  php artisan migrate --seed --force
  npm ci && npm run build
  php artisan serve --host=0.0.0.0 --port=8000
"
# Visit: http://localhost:8000
# Admin: http://localhost:8000/admin (admin@liwalocalbasket.ae / password)
```

> **Note:** Stripe test keys are pre-configured in `.env` for card payment demo. Webhook requires ngrok for live testing.

### 📋 Judge Checklist (Copy-Paste)

- [ ] Problem statement aligns with Al Dhafra producer needs
- [ ] SRS covers all functional/non-functional requirements
- [ ] Demo script shows complete user flow (QR → catalog → basket → checkout → confirmation)
- [ ] Tests pass: `php artisan test` (56/56)
- [ ] Security: No card data stored, CSP/HSTS, consent versioning, anonymization works
- [ ] Privacy: Opt-out functional, exports anonymized, phone hashing in campaigns
- [ ] Arabic/RTL: Switch language, verify layout flips
- [ ] Admin: Dashboard stats, order actions (status/audit/anonymize/export), partnership proofs
- [ ] Reorder: Campaign landing, click/order tracking, opt-out
- [ ] Code quality: `./vendor/bin/pint --test && ./vendor/bin/phpstan analyse`
- [ ] CI/CD: Open source configs (GitLab, Woodpecker, Renovate)
- [ ] Documentation: 15+ files, traceable from SRS → Implementation → Tests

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

---

## Stack

| Layer | Technology |
|-------|------------|
| **Backend** | PHP 8.3+, Laravel 13 |
| **Admin** | Filament 3 |
| **Frontend** | Blade, Tailwind CSS v4, Vite |
| **Database** | SQLite (dev), PostgreSQL-ready |
| **Queue/Cache** | Database (default), Redis (recommended) |
| **Payments** | Stripe Hosted Checkout (optional) |
| **Testing** | PHPUnit 12, 56 tests |
| **Static Analysis** | PHPStan / Larastan (level 5) |
| **Code Style** | Laravel Pint |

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

---

## API Endpoints (Web Routes)

| Method | URI | Controller | Description |
|--------|-----|------------|-------------|
| GET | `/` | `CatalogController@home` | Landing page |
| GET | `/catalog` | `CatalogController@index` | Product catalog |
| GET | `/catalog/{producer}` | `CatalogController@producer` | Producer catalog |
| GET | `/qr/{slug}` | `QrRedirectController@show` | QR entry → catalog |
| GET | `/reorder/{slug}` | `ReorderController@show` | Reorder landing |
| POST | `/reorder/{slug}/opt-out` | `ReorderController@optOut` | Opt-out (rate limited) |
| GET | `/basket` | `BasketController@index` | View basket |
| POST | `/basket` | `BasketController@add` | Add to basket |
| PATCH | `/basket/{product}` | `BasketController@update` | Update quantity |
| DELETE | `/basket/{product}` | `BasketController@destroy` | Remove item |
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
- Producers, Categories, Products, Pickup Locations, Pickup Slots
- Orders (with Items relation manager)
- Campaigns, Notification Logs, Audit Logs, Opt-outs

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
| `discount_codes` | `false` | Coupon/promo system |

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
├── Filament/             # Admin resources, widgets, exports
├── Http/
│   ├── Controllers/      # Web controllers
│   └── Middleware/       # SecurityHeaders, SetLocale
├── Jobs/                 # NotifyProducer (queued)
├── Models/               # Eloquent models + Concerns (state machine)
├── Notifications/        # OrderConfirmationNotification
├── Payments/             # StripeGateway
├── Providers/            # PennantServiceProvider, Filament, App
└── Services/             # OrderCalculator (shared logic)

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