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
| 1 | Public catalog & browsing (FR-01–07) + i18n/RTL | M | 1 | ✅ | Sprint 1 |
| 2 | Basket & checkout, consent, phone, idempotency (FR-08–18) | L | 1 | ✅ | Sprint 2 |
| 3 | Pickup slot UI, confirmation, QR entry (FR-14,19–22) | M | 1 | ✅ | Sprint 3 |
| 4 | Producer notifications end-to-end (FR-23–28) | M | 1 | ✅ | Sprint 4 |
| 5 | Reorder campaigns & opt-out (FR-37–42) | M | 1 | ✅ | Sprint 5 |
| 6 | Privacy/evidence, admin polish, go-live prep (FR-43–47) | L | 1 | ✅ | Sprint 6 |
| 7 | Online card payments via Stripe (optional) (FR-48–52) | M | 1 | ✅ | Sprint 7 |
| 8 | Submission evidence & partnership proof (score) | S | 1 | ✅ | Sprint 8 |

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

---

## Sprint 1: Public catalog & browsing (FR-01–07) + i18n/RTL
**Definition of done:** a visitor can browse the active catalog on mobile in EN or AR
with correct RTL, filtered by producer and category.

### F1.1 Catalog data & query
- [x] `CatalogController` with active-only scope and producer/category filters
- [x] Reuse `Product::active()` / `Producer::active()` scopes

**Acceptance criteria**
- AC1.1.1: Given active and inactive products, when GET `/catalog`, then only active products and producers are shown.
- AC1.1.2: Given a `producer` filter, when GET `/catalog?producer={id}`, then only that producer's active products are shown.
- AC1.1.3: Given a `category` filter, when GET `/catalog?category={slug}`, then only that category's active products are shown.

### F1.2 Catalog & landing pages
- [x] Product grid + producer cards with price (AED), unit, stock badge, image
- [x] Landing page at `/` with value proposition and CTA to `/catalog`
- [x] 360px layout with no horizontal scroll

**Acceptance criteria**
- AC1.2.1: Given the catalog, when rendered, then each product shows name (EN/AR), price, unit, producer, image and stock badge.
- AC1.2.2: Given a 360px viewport, when loading `/catalog`, then there is no horizontal scroll and it loads in under 3s on 3G.
- AC1.2.3: Given `/`, then a landing page with value proposition and a CTA to the catalog is shown.

### F1.3 i18n & RTL
- [x] Language toggle (EN/AR) wired to `SetLocale`
- [x] `<html dir="rtl">` for Arabic; all catalog strings from `lang/*`

**Acceptance criteria**
- AC1.3.1: Given locale `ar`, when switching, then copy is Arabic and the layout is RTL.
- AC1.3.2: Given locale `en`, when switching, then copy is English and the layout is LTR.

### Progress notes
(2026-12-02) Built CatalogController (home/index/producer), Blade catalog + landing,
EN/AR toggle with `dir` switching, active-only query (product + producer). 10 feature
tests added (AC1.1.1–AC1.3.2, S1.1, S1.2), all green. Screenshots captured at
desktop/360px and AR for human visual confirmation (model cannot view images).

---

## Sprint 2: Basket & checkout, consent, phone, idempotency (FR-08–18)
**Definition of done:** a guest can build a basket, check out with a valid UAE phone
and mandatory consent, receive an order reference, and a producer notification is queued;
double-submit creates exactly one order.

### F2.1 Basket (session, no account)
- [x] `BasketController`: add / update / remove, quantity ≥ 1, running AED total
- [x] Basket page lists line items, quantities, total, continue CTA

**Acceptance criteria**
- AC2.1.1: Given active products, when adding to basket, then the basket shows items and quantities without login.
- AC2.1.2: Given basket items, when viewing the basket, then the total equals Σ(quantity × price) in AED, computed server-side.
- AC2.1.3: Given a basket, when setting a quantity below 1 or submitting empty, then it is blocked.

### F2.2 Checkout form & validation
- [x] Fields: full name, phone, pickup slot (selectable only), notes, mandatory consent + privacy note
- [x] UAE phone normalization (`05x…` / `+9715x…` → `+9715…`)
- [x] Consent enforced server-side; empty basket blocked

**Acceptance criteria**
- AC2.2.1: Given consent unchecked, when submitting, then the order is blocked with a clear message.
- AC2.2.2: Given phone `12345`, then a validation error; `05x…` and `+9715x…` are accepted and normalized.

### F2.3 PlaceOrder (transactional) + idempotency
- [x] `PlaceOrder` action: validate → recompute totals → reference → persist order+items → dispatch `NotifyProducer` → clear basket
- [x] One-time checkout token guards double submit
- [x] Confirmation page by reference (no listing)

**Acceptance criteria**
- AC2.3.1: Given valid checkout, when submitting, then an order with reference, status `pending`, server total, locale and source slug is created and a notification is queued.
- AC2.3.2: Given a double submit, then exactly one order is created.
- AC2.3.3: Given a successful order, when opening `/orders/{reference}`, then the reference and summary are shown.

### Progress notes
(2026-12-02) Built session basket (add/update/remove, server total), checkout form
(name/phone/slot/notes/consent + privacy note), `PlaceOrder` (server-recomputed totals,
reference, consent, locale, source, queued `NotifyProducer`), one-time checkout token,
reference-gated confirmation, `throttle:5,1` on POST /checkout. 11 feature tests
(AC2.1.1–AC2.3.3, S2.1–S2.3) green; full suite 23/23. FR-15 (customer message) is Should
and deferred; confirmation page covers FR-14.

---

## Sprint 3: Pickup slot UI, QR entry, confirmation (FR-14, 19–22)
**Definition of done:** a QR scan lands on the catalog with the source recorded, only
selectable slots are offered, and the confirmation shows the full pickup details.

### F3.1 QR entry point
- [x] `GET /qr/{slug}` validates the slug, records it as the source, redirects to `/catalog`
- [x] Invalid slug falls back to `/catalog` without error

**Acceptance criteria**
- AC3.1.1: Given a valid QR slug, when GET `/qr/{slug}`, then the visitor is redirected to `/catalog` and the slug is stored as the order source.
- AC3.1.2: Given an invalid QR slug, when GET `/qr/{slug}`, then the visitor is redirected to `/catalog` without error.

### F3.2 Pickup slot selection
- [x] Closed and full slots are excluded from the checkout selector
- [x] Exactly one slot is required per order

**Acceptance criteria**
- AC3.2.1: Given a closed slot, when loading checkout, then it is not offered.
- AC3.2.2: Given a full slot (capacity reached), when loading checkout, then it is not offered.
- AC3.2.3: Given checkout, when submitting without a slot, then it is rejected.

### F3.3 Confirmation
- [x] Confirmation shows reference, items, pickup location, address and time

**Acceptance criteria**
- AC3.3.1: Given a completed order, when opening `/orders/{reference}`, then the reference, items, pickup location, address and time are shown.

### Progress notes
(2026-12-02) Added `QrRedirectController` (`/qr/{slug}` validates slug, stores source,
redirects to catalog), source-slug fallback in checkout, slot exclusion for closed/full
slots (already via `isSelectable`), confirmation shows location/address/time. 7 feature
tests (AC3.1.1–AC3.3.1, S3.1) green; full suite 30/30.

---

## Sprint 4: Producer notifications end-to-end (FR-23–28)
**Definition of done:** order creation queues a per-producer notification with full order
content, attempts are logged, failures retry then alert the admin, and the admin can resend.

### F4.1 Async dispatch & logging
- [x] `NotifyProducer` (ShouldQueue) writes one `notification_logs` row per producer with channel, recipient, status, attempts, error
- [x] Email content includes reference, items, quantities, pickup slot

**Acceptance criteria**
- AC4.1.1: Given an order with items from two producers, when `NotifyProducer` runs, then two `notification_logs` rows are written (one per producer) with status `sent`.
- AC4.1.2: Given an order, when it is placed, then the notification is queued (job pushed), not run inline.

### F4.2 Failure, retry, admin alert
- [x] On failure the log is `failed` with the error; the job retries up to 3 times with backoff
- [x] On final failure the admin is alerted (error log + failed log visible in the admin)

**Acceptance criteria**
- AC4.2.1: Given a failing channel, when the job runs, then the log is `failed` with an error message and the admin is alerted.

### F4.3 Manual resend
- [x] Admin can re-dispatch the notification from the order record (Filament action)

**Acceptance criteria**
- AC4.3.1: Given an order, when the admin resends, then a new notification is queued and logged.

### Progress notes
(2026-12-02) Hardened `NotifyProducer`: one log per producer (updateOrCreate, attempts
accumulate), throws on failure to trigger 3× retry with backoff, `failed()` logs an error
alert and marks queued logs failed. Email content includes reference/items/qty/slot.
Manual resend dispatches a new job. 4 feature tests (AC4.1.1–AC4.3.1) green; full suite
34/34. FR-15 customer message still deferred (Should).

---

## Sprint 5: Reorder campaigns & opt-out (FR-37–42)
**Definition of done:** a consented customer can be sent a trackable reorder link, land on
a curated reorder page, place a repeat order linked to the campaign, and opt out of all
future campaigns.

### F5.1 Reorder landing & tracking
- [x] `GET /reorder/{slug}` shows the campaign's curated products and records a click event
- [x] A repeat order placed from the page records an `order` event linked to the campaign
- [x] Trackable link uses the campaign slug (`/reorder/{slug}`)

**Acceptance criteria**
- AC5.1.1: Given a campaign slug, when GET `/reorder/{slug}`, then the curated landing is shown and a `click` event is recorded.
- AC5.1.2: Given a reorder from the page, when the order is placed, then an `order` event links the order to the campaign.
- AC5.1.3: Given a campaign, when the message is generated, then it contains the trackable `/reorder/{slug}` link.

### F5.2 Opt-out & send
- [x] `POST /reorder/{slug}/opt-out` stores the phone hash and excludes it from future sends
- [x] `SendCampaign` logs a `sent` event per recipient and skips opt-outs

**Acceptance criteria**
- AC5.2.1: Given a phone, when opting out, then it is excluded from future campaign sends.
- AC5.2.2: Given a campaign, when `SendCampaign` runs, then opt-outs receive no `sent` event and non-opt-outs get one.

### Progress notes
(2026-12-02) Added `opt_outs` table + `OptOut` model, `SendCampaign` action (filters
opt-outs, logs `sent` events, sets sent_at), `ReorderController` (landing records
`click`, opt-out stores phone hash), `PlaceOrder` records an `order` event when a campaign
is in session. 5 feature tests (AC5.1.1–AC5.2.2) green; full suite 39/39. FR-42 farm box
page (Could) deferred.

---

## Sprint 6: Privacy/evidence, admin polish, go-live prep (FR-43–47)
**Definition of done:** every order carries a consent status, timestamp and wording version;
an admin can anonymize an order and export only anonymized evidence; no payment card data is
stored; the dashboard shows the operational counts; and the repository ships a go-live
checklist, an operations runbook and a v1.0.0 changelog.

### F6.1 Privacy & evidence
- [x] Consent status, timestamp and wording version stored per order (FR-43)
- [x] Admin action to anonymize an order (name/phone → placeholders, `anonymized_at`) (FR-44)
- [x] Anonymized-aware CSV export — the only order data committed to the repo (FR-45)
- [x] No payment card data stored anywhere in the schema (FR-46)
- [x] Short privacy note on the checkout form (purpose + retention) (FR-47)

**Acceptance criteria**
- AC6.1.1: Given an order, when the admin anonymizes it, then name and phone are `[anonymized]` and `anonymized_at` is set.
- AC6.1.2: Given an anonymized order, when it is exported, then the `customer_name` and `customer_phone` columns show `[anonymized]` and no real PII.
- AC6.1.3: Given a placed order, then `consent_given` is true, `consent_version` is `v1`, and `consent_at` is set.

### F6.2 Admin polish
- [x] Dashboard counts: orders today, pending, total AED, active producers, failed notifications (FR-35, NFR-16)

**Acceptance criteria**
- AC6.2.1: Given an authenticated admin, when opening `/admin`, then the dashboard shows orders today, pending orders, total AED value, active producers and failed notifications.

### F6.3 Go-live preparation
- [x] `docs/Go_live_checklist.md` — pre-flight, pilot window, rollback
- [x] `docs/Operations.md` — backup/restore, monitoring, incident runbook
- [x] `CHANGELOG.md` — v1.0.0 release notes

**Acceptance criteria**
- AC6.3.1: Given the repository, then `docs/Go_live_checklist.md` and `docs/Operations.md` exist and document the go-live steps and operations runbook.
- AC6.3.2: Given the release, then `CHANGELOG.md` documents the `v1.0.0` release.

### Progress notes
(2026-12-02) Sprint 6 is the privacy/evidence and go-live gate. Consent versioning (FR-43),
anonymize (FR-44) and the anonymized-aware exporter (FR-45) already existed from Sprint 0;
this sprint adds the automated evidence tests (T-12), a failed-notifications dashboard stat
(FR-35/NFR-16), a schema guard proving no card data (FR-46), and the go-live/operations docs
plus the v1.0.0 changelog. 8 feature/unit tests (AC6.1.1–AC6.3.2, S6.1, S6.2) green; full
suite 47/47.

---

## Sprint 7: Online card payments via Stripe (optional) (FR-48–52)
**Definition of done:** a guest can choose to pay online by card at checkout; the order is
created and the visitor is redirected to Stripe's hosted Checkout; a signed webhook marks the
order paid; paying at pickup still works; and no card data is ever stored.

### F7.1 Stripe hosted checkout
- [x] `PaymentGateway` contract + `StripeGateway` (hosted Checkout Session, AED, server-side amount)
- [x] Orders carry `payment_method` (pickup|card) and `payment_status` (unpaid|awaiting|paid|failed|refunded)
- [x] Card checkout redirects to Stripe; `payment_reference` stores the session id

**Acceptance criteria**
- AC7.1.1: Given checkout with `payment_method=card`, when submitted, then an order is created with `payment_method=card`, `payment_status=awaiting`, a `payment_reference` is stored, and the visitor is redirected to the gateway URL.
- AC7.1.2: Given a signed `checkout.session.completed` webhook for a known session, when handled, then the order's `payment_status` becomes `paid`.
- AC7.1.3: Given checkout without a card choice (default), then the order is created with `payment_method=pickup` and `payment_status=unpaid` (existing flow unchanged).

### F7.2 Webhook security & reconciliation
- [x] Webhook signature verified; invalid payloads rejected
- [x] No card data stored (hosted checkout keeps card data off our servers)

**Acceptance criteria**
- AC7.2.1: Given a webhook with an invalid signature, when handled, then it is rejected with 400 and the order is unchanged.
- AC7.2.2: Given the `orders` schema, then no card data columns exist.

### F7.3 Payment visibility
- [x] Confirmation page and admin order list show payment method/status

**Acceptance criteria**
- AC7.3.1: Given a paid order, when opening the confirmation, then the payment status is shown.

### Progress notes
(2026-12-02) Added `stripe/stripe-php`, `PaymentGateway` contract + `StripeGateway` (hosted
Checkout, AED minor units), `StripeWebhookController` (signature-verified), payment fields on
`orders`, a card option on checkout, and payment status on the confirmation + admin list. 6
tests (AC7.1.1–AC7.3.1, S7.1, S7.2) green; full suite 53/53. Reverses D-003 (see D-006).

---

## Sprint 8: Submission evidence & partnership proof (score)
**Definition of done:** the repository ships the artifacts the judging rubric rewards —
producer partnership proof, an anonymized evidence export, a T-01–T-15 execution record,
and a ≤3-minute demo script — so the team only needs to run the real-user pilot and record
the video.

### F8.1 Partnership proof
- [x] `docs/partnership-proof/` with per-producer proof + README
- [x] Seed populates `producers.partnership_proof_path`

**Acceptance criteria**
- AC8.1.1: Given the repository, then `docs/partnership-proof/` contains proof for at least one producer and the seed populates `partnership_proof_path`.

### F8.2 Evidence & execution record
- [x] `docs/evidence/anonymized-orders.csv` (anonymized export)
- [x] `docs/Test_execution.md` (T-01–T-15) and `docs/Demo_script.md`

**Acceptance criteria**
- AC8.1.2: Given the repository, then `docs/evidence/anonymized-orders.csv` exists and contains only `[anonymized]` name/phone placeholders.
- AC8.1.3: Given the repository, then `docs/Test_execution.md` maps T-01–T-15 and `docs/Demo_script.md` exists.

### Progress notes
(2026-12-02) Added the submission package the rubric scores: partnership proof (FR-30),
an anonymized evidence export, a T-01–T-15 execution record, and a demo script; wired
`partnership_proof_path` into the seed and refreshed the README. 3 unit tests
(AC8.1.1–AC8.1.3) green; full suite 56/56. Real-user pilot (T-15) and photos remain a
team task.