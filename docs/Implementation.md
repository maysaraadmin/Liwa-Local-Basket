# Implementation Plan: Liwa Local Basket

## Overview
Liwa Local Basket is a web-based pre-order and festival-pickup service for licensed
Al Dhafra producers, with a post-festival reorder channel. A visitor browses a
curated bilingual (EN/AR) catalog, builds a basket without an account, checks out
with a mandatory consent checkbox and a UAE phone number, and picks a pickup slot.
Producers are notified of each order (queued, pluggable channel). An admin operates
the back office in Filament: producers, products, pickup slots, orders, campaigns,
and anonymized evidence export. Scope and acceptance detail live in `docs/SRS.md`.

## Stack
Backend: Laravel 13 (PHP 8.3) · Frontend: Blade + Tailwind CSS v4 (Vite) ·
Database: SQLite (PostgreSQL-ready schema) · Admin: Filament 3 · Auth: Filament
session auth, no public registration · Hosting: self-hosted VPS/PaaS · Payments:
none in MVP (cash/bank transfer at pickup) · Email: Laravel Mail · Queue: database
· CI: none yet (see D-001).

## How to run
- Install: `composer install` then `npm install`
- Setup: copy `.env.example` to `.env`, `php artisan key:generate`,
  `php artisan migrate --seed`
- Run: `php artisan serve` (public) and `php artisan queue:work` (notifications)
- Build assets: `npm run build`
- Tests: `php artisan test`
- Lint: `./vendor/bin/pint`
- Docs check: `bash sprint-spec-workflow/src/sprint-spec-workflow/check_docs.sh tests`

## Sprint Status
| Sprint | Goal | Size (S/M/L) | Sessions used | Status | Handoff |
|---|---|---|---|---|---|
| 0.1 | Project scaffold & data model (existing) | M | 1 | ✅ | Sprint 0 |
| 0.2 | Admin panel / Filament resources (existing) | M | 1 | ✅ | Sprint 0 |
| 0.3 | Order management actions (existing) | M | 1 | ✅ | Sprint 0 |
| 0.4 | Notifications & i18n foundation (existing) | S | 1 | ✅ | Sprint 0 |
| 1 | Public catalog & browsing (FR-01–07) + i18n/RTL | M | | ⬜ | |
| 2 | Basket & checkout, consent, phone, idempotency (FR-08–18) | L | | ⬜ | |
| 3 | Pickup slot UI, confirmation, QR entry (FR-14,19–22) | M | | ⬜ | |
| 4 | Producer notifications end-to-end (FR-23–28) | M | | ⬜ | |
| 5 | Reorder campaigns & opt-out (FR-37–42) | M | | ⬜ | |
| 6 | Privacy/evidence, admin polish, go-live prep (FR-43–47) | L | | ⬜ | |

---

## Sprint 0.1: Project scaffold & data model (existing)
**Definition of done:** a fresh checkout migrates and seeds the full SRS data model.

### F0.1.1 Migrations for all entities
- [x] Producers, categories, products, pickup locations, pickup slots
- [x] Orders, order items, notification logs, campaigns, campaign events, audit logs
- [x] Foreign keys, soft deletes on producers/products, server-side total fields

**Acceptance criteria**
- AC0.1.1: Given a fresh checkout, when running `php artisan migrate --seed`, then all entities exist and demo data is seeded.
- AC0.1.2: Given the seeded database, when listing products, then 8 active products across 4 categories are present.

### F0.1.2 Eloquent models
- [x] Relationships, casts, and scopes on all models

**Acceptance criteria**
- AC0.1.3: Given a product, when reading `price_aed`, then it is cast to a 2-decimal value.

### Progress notes
(2026-12-02) Baseline recorded retroactively from the scaffold built this session.

---

## Sprint 0.2: Admin panel / Filament resources (existing)
**Definition of done:** an authenticated admin can manage every entity in `/admin`.

### F0.2.1 Filament resources
- [x] Resources for producers, categories, products, locations, slots, orders, campaigns, notification logs
- [x] Dashboard stats widget (orders today, pending, total AED, active producers)

**Acceptance criteria**
- AC0.2.1: Given an authenticated admin, when opening `/admin`, then the dashboard and all resources are available.
- AC0.2.2: Given an unauthenticated visitor, when opening `/admin`, then they are redirected to the login page.

### Progress notes
(2026-12-02) Baseline recorded retroactively.

---

## Sprint 0.3: Order management actions (existing)
**Definition of done:** admin can action orders with an audit trail and export.

### F0.3.1 Order actions
- [x] Update status with audit log (FR-33)
- [x] Resend producer notification (FR-28)
- [x] Anonymize order (FR-44)
- [x] CSV export, anonymized-aware (FR-34/45)

**Acceptance criteria**
- AC0.3.1: Given an order, when the admin updates its status, then an `audit_logs` row records who and when.
- AC0.3.2: Given an order, when the admin anonymizes it, then name and phone become placeholders and `anonymized_at` is set.

### Progress notes
(2026-12-02) Baseline recorded retroactively.

---

## Sprint 0.4: Notifications & i18n foundation (existing)
**Definition of done:** queued producer notifications and an EN/AR locale foundation exist.

### F0.4.1 Notification channels & job
- [x] `NotificationChannel` contract with email/whatsapp/telegram implementations (FR-27)
- [x] Queued `NotifyProducer` job with retry/backoff and per-producer logs (FR-24/25/26)

### F0.4.2 i18n foundation
- [x] `SetLocale` middleware and `lang/en` + `lang/ar` catalogs (NFR-10/11)

**Acceptance criteria**
- AC0.4.1: Given an order, when `NotifyProducer` runs, then a `notification_logs` row is written per producer.
- AC0.4.2: Given the `ar` locale, when rendering, then translations load from `lang/ar/messages.php`.

### Progress notes
(2026-12-02) Baseline recorded retroactively.