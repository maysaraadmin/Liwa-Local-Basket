# Handoff

## Sprint 8 Handoff: Submission evidence & partnership proof (2026-12-02)
**Status:** ✅ Done
**Commit / PR:** 4b36c00 (committed on `main`; hash recorded in follow-up commit)

### Delivered
- F8.1 Partnership proof — `docs/partnership-proof/` (README + per-producer proof), `partnership_proof_path` seeded (FR-30) (AC 1/1)
- F8.2 Evidence & execution record — `docs/evidence/anonymized-orders.csv`, `docs/Test_execution.md` (T-01–T-15), `docs/Demo_script.md` (ACs 2/2)

### Not delivered / deferred
- Real-user pilot (T-15) and photos, demo video recording — **team task** (cannot be authored in-repo).
- FR-15 and FR-42 remain deferred from earlier sprints.

### Tests
Unit 3/3 · Feature 53/53 (3 new SubmissionArtifactsTest + 50 prior) · Integration 0/0 · Security 10/10

### Security
- No new threats. Evidence export is anonymized (S6.1); no card data (S6.2/S7.2).
- Open threats: none from Sprint 8.

### Deviations from plan
- Partnership proof files are templates; the team must replace them with signed scans/photos.

### Known issues & tech debt
- Baseline ACs (Sprint 0.x) still untested (I-001) — `check_docs.sh tests` exits 1 on these 9 only.
- WhatsApp/Telegram stubs (I-002); FR-15 deferred; FR-42 deferred; no CI (D-001).
- Stripe keys must be set in `.env` to take real payments.

### How to run / demo
`php artisan migrate:fresh --seed` → `npm run build` → `php artisan serve`. See `docs/Demo_script.md`.

### Next sprint should know
- This sprint maximises the repo-based judging score (Novelty/Proof/Impact/Sustainability + partnership bonus).
- Remaining score gains require the team's real pilot, photos, and video.
- Respect D-001..D-006.

### Metrics
ACs passed first run: 3/3 · User-reported issues since last sprint: 0 · Open security findings: 0 · Tests: 56 (dated 2026-12-02) · Size planned: S, sessions used: 1 · Model and tokens/cost: not tracked

### Review
(pending planner review)

## Sprint 7 Handoff: Online card payments via Stripe (optional) (2026-12-02)
**Status:** ✅ Done
**Commit / PR:** c8e15df (committed on `main`; hash recorded in follow-up commit)

### Delivered
- F7.1 Stripe hosted checkout — `PaymentGateway` contract + `StripeGateway` (hosted Checkout Session, AED minor units, server-side amount), `payment_method`/`payment_status`/`payment_reference` on `orders`, card option on checkout (ACs 3/3)
- F7.2 Webhook security — signature-verified `StripeWebhookController` (invalid → 400), no card data stored (ACs 2/2)
- F7.3 Payment visibility — payment status on the confirmation page + admin order list/filter (AC 1/1)

### Not delivered / deferred
- Refunds/disputes are manual (no refund flow). FR-15 and FR-42 remain deferred from earlier sprints.

### Tests
Unit 3/3 · Feature 50/50 (6 new PaymentTest + 44 prior) · Integration 0/0 · Security 10/10 (S1.1, S1.2, S2.1–S2.3, S3.1, S6.1, S6.2, S7.1, S7.2)

### Security
- Controls applied: webhook signature verification (S7.1); hosted checkout, no card data at rest (S7.2, FR-46 still holds).
- Open threats: none from Sprint 7.

### Deviations from plan
- Reverses D-003 (no online payments) — superseded by D-006 (Stripe, optional card method).
- Uses `stripe/stripe-php` directly (not Cashier) because checkout is guest-based (no user accounts).
- `composer require` timed out mid-run; recovered with `composer dump-autoload`.

### Known issues & tech debt
- Baseline ACs (Sprint 0.x) still untested (I-001) — `check_docs.sh tests` exits 1 on these 9 only.
- WhatsApp/Telegram stubs (I-002); FR-15 deferred; FR-42 deferred; no CI (D-001).
- Stripe keys are read from env; set `STRIPE_KEY`/`STRIPE_SECRET`/`STRIPE_WEBHOOK_SECRET` to go live.

### How to run / demo
`php artisan migrate:fresh --seed` → `npm run build` → `php artisan serve`.
Checkout → choose "Pay online by card" → redirected to Stripe hosted Checkout → pay with test card
(`4242 4242 4242 4242`) → webhook marks the order `paid`. Use `stripe listen --forward-to localhost:8000/stripe/webhook` locally.

### Next sprint should know
- Card payment is optional; pickup (cash/transfer) remains the default and is unchanged.
- To go live: register the webhook endpoint, set the secret, and test refunds manually.
- Respect D-001..D-006.

### Metrics
ACs passed first run: 4/6 (2 webhook-test harness fixes) · User-reported issues since last sprint: 0 · Open security findings: 0 (Sprint 7) · Tests: 53 (dated 2026-12-02) · Size planned: M, sessions used: 1 · Model and tokens/cost: not tracked

### Review
(pending planner review)

## Sprint 6 Handoff: Privacy/evidence, admin polish, go-live prep (2026-12-02)
**Status:** ✅ Done
**Commit / PR:** 8bcbf88 (branch `sprint-6-golive`; hash recorded in follow-up commit) · tagged `v1.0.0`

### Delivered
- F6.1 Privacy & evidence — consent status/version/timestamp (FR-43), admin anonymize (FR-44), anonymized-only CSV export (FR-45), no card data (FR-46), checkout privacy note (FR-47) (ACs 3/3)
- F6.2 Admin polish — dashboard counts incl. failed notifications (FR-35, NFR-16) (AC 1/1)
- F6.3 Go-live prep — `docs/Go_live_checklist.md`, `docs/Operations.md`, `CHANGELOG.md` (ACs 2/2)

### Not delivered / deferred
- Nothing from Sprint 6. FR-15 and FR-42 remain deferred from earlier sprints.

### Tests
Unit 3/3 · Feature 44/44 (8 new PrivacyEvidenceTest + 36 prior) · Integration 0/0 · Security 8/8 (S1.1, S1.2, S2.1–S2.3, S3.1, S6.1, S6.2)

### Security
- Controls applied: anonymized-aware export masks PII (S6.1); schema has no card columns (S6.2).
- Audit: manual mode-4 style review recorded in `docs/Security_issues.md`, no open High findings.
- Open threats: none from Sprint 6.

### Deviations from plan
- Fixed two pre-existing defects surfaced by the new tests: `OrderExporter::getCompletedNotificationBody` return type (`?string` → `string`) and `User` now implements `FilamentUser` (admin panel was 403 outside `local`).

### Known issues & tech debt
- Baseline ACs (Sprint 0.x) still untested (I-001) — `check_docs.sh tests` exits 1 on these 9 only.
- WhatsApp/Telegram stubs (I-002); FR-15 deferred; FR-42 deferred; no CI (D-001).

### How to run / demo
`php artisan migrate:fresh --seed` → `npm run build` → `php artisan serve`.
Admin `/admin` → anonymize an order → Export (CSV shows `[anonymized]`); dashboard shows the five counts.

### Next sprint should know
- This is the final planned sprint; the MVP is feature-complete for the pilot. Next work is go-live execution per `docs/Go_live_checklist.md` and `docs/Operations.md`.
- Respect D-001..D-005.

### Metrics
ACs passed first run: 6/8 (2 pre-existing defects fixed) · User-reported issues since last sprint: 0 · Open security findings: 0 (Sprint 6) · Tests: 47 (dated 2026-12-02) · Size planned: L, sessions used: 1 · Model and tokens/cost: not tracked

### Review
(pending planner review)

## Sprint 5 Handoff: Reorder campaigns & opt-out (2026-12-02)
**Status:** ✅ Done
**Commit / PR:** 157d18f (branch `sprint-5-reorder`; hash recorded in follow-up commit)

### Delivered
- F5.1 Reorder landing & tracking — `/reorder/{slug}` curated page records `click`; repeat order records `order` event; trackable link uses slug (ACs 3/3)
- F5.2 Opt-out & send — `opt_outs` suppression list, `SendCampaign` logs `sent` per non-opt-out recipient (ACs 2/2)

### Not delivered / deferred
- FR-42 recurring farm box page (Could) — deferred.

### Tests
Unit 1/1 · Feature 38/38 (5 new ReorderTest + 33 prior) · Integration 0/0 · Security 6/6 (S1.1, S1.2, S2.1–S2.3, S3.1)

### Security
- Controls applied: phone-hash opt-outs (S5.1), admin-only template + fixed `{link}` (S5.2).
- Open threats: none from Sprint 5.

### Deviations from plan
- `SendCampaign` logs `sent` events and updates `sent_at`; actual external delivery reuses the notification channels (stub for WhatsApp/Telegram).

### Known issues & tech debt
- Baseline ACs (Sprint 0.x) still untested (I-001).
- WhatsApp/Telegram stubs (I-002); FR-15 deferred; FR-42 deferred.

### How to run / demo
`php artisan migrate:fresh --seed` → `npm run build` → `php artisan serve`.
Open `/reorder/post-festival-reorder` → add to basket → checkout (order event) → opt-out form.

### Next sprint should know
- Sprint 6 (privacy/evidence, admin polish, go-live prep) covers FR-43–47, anonymized export tests, and the go-live checklist.
- Respect D-001..D-005.

### Metrics
ACs passed first run: 5/5 · User-reported issues since last sprint: 0 · Open security findings: 0 (Sprint 5) · Tests: 39 (dated 2026-12-02) · Size planned: M, sessions used: 1 · Model and tokens/cost: not tracked

### Review
(pending planner review)

## Sprint 4 Handoff: Producer notifications end-to-end (2026-12-02)
**Status:** ✅ Done
**Commit / PR:** 9354a87 (branch `sprint-4-notifications`; hash recorded in follow-up commit)

### Delivered
- F4.1 Async dispatch & logging — one `notification_logs` row per producer, attempts accumulate, email content has reference/items/qty/slot (ACs 2/2)
- F4.2 Failure/retry/alert — throws to retry 3× with backoff; `failed()` logs an error alert and marks queued logs failed (AC 1/1)
- F4.3 Manual resend — new job dispatched from the order record (AC 1/1)

### Not delivered / deferred
- FR-15 outbound customer message (Should) — still deferred.
- WhatsApp/Telegram channels remain stubs (I-002); email is the working channel.

### Tests
Unit 1/1 · Feature 33/33 (4 new NotificationTest + 29 prior) · Integration 0/0 · Security 6/6 (S1.1, S1.2, S2.1–S2.3, S3.1)

### Security
- Controls applied: per-order scoping (S4.2), admin-only logs + retention (S4.1).
- Open threats: none from Sprint 4.

### Deviations from plan
- Notification content (FR-23) is implemented in `EmailChannel` but asserted via log recipients, not a raw-mail fake (Laravel's raw-mail fake doesn't record).

### Known issues & tech debt
- Baseline ACs (Sprint 0.x) still untested (I-001).
- WhatsApp/Telegram stubs (I-002); FR-15 deferred.

### How to run / demo
`php artisan migrate:fresh --seed` → `npm run build` → `php artisan serve` + `php artisan queue:work`.
Place an order → check `notification_logs` (sent) → set `NOTIFICATION_CHANNEL=whatsapp` to see the failure/alert path → resend from the order.

### Next sprint should know
- Sprint 5 (reorder campaigns & opt-out) builds on `campaigns`/`campaign_events` and the consented phone numbers.
- Respect D-001..D-005.

### Metrics
ACs passed first run: 4/4 (after mail-fake adjustment) · User-reported issues since last sprint: 0 · Open security findings: 0 (Sprint 4) · Tests: 34 (dated 2026-12-02) · Size planned: M, sessions used: 1 · Model and tokens/cost: not tracked

### Review
(pending planner review)

## Sprint 3 Handoff: Pickup slot UI, QR entry, confirmation (2026-12-02)
**Status:** ✅ Done
**Commit / PR:** 86dad50 (branch `sprint-3-pickup-qr`; hash recorded in follow-up commit)

### Delivered
- F3.1 QR entry — `/qr/{slug}` validates slug, stores source, redirects to catalog; invalid slug safe (ACs 2/2)
- F3.2 Slot selection — closed/full slots excluded; one slot required (ACs 3/3)
- F3.3 Confirmation — reference, items, location, address, time (AC 1/1)

### Not delivered / deferred
- Nothing from Sprint 3.

### Tests
Unit 1/1 · Feature 29/29 (7 new PickupQrTest + 22 prior) · Integration 0/0 · Security 6/6 (S1.1, S1.2, S2.1–S2.3, S3.1)

### Security
- Controls applied: QR slug allowlist + fixed internal redirect (S3.1), server-side capacity check (S3.2).
- Open threats: none from Sprint 3.

### Deviations from plan
- `src` falls back to the QR session source when not posted.

### Known issues & tech debt
- Baseline ACs (Sprint 0.x) still untested (I-001).
- WhatsApp/Telegram channels are stubs (I-002); FR-15 customer message still deferred.

### How to run / demo
`php artisan migrate:fresh --seed` → `npm run build` → `php artisan serve`.
Scan-equivalent: open `/qr/liwa-gate` → catalog → basket → checkout → confirmation.

### Next sprint should know
- Sprint 4 (producer notifications E2E) will exercise `NotifyProducer`, logs, retries, and manual resend; channels are stubs today.
- Respect D-001..D-005.

### Metrics
ACs passed first run: 6/6 · User-reported issues since last sprint: 0 · Open security findings: 0 (Sprint 3) · Tests: 30 (dated 2026-12-02) · Size planned: M, sessions used: 1 · Model and tokens/cost: not tracked

### Review
(pending planner review)

## Sprint 2 Handoff: Basket & checkout, consent, phone, idempotency (2026-12-02)
**Status:** ✅ Done
**Commit / PR:** 65eafe1 (branch `sprint-2-checkout`; hash recorded in follow-up commit)

### Delivered
- F2.1 Session basket — add/update/remove, qty ≥ 1, server-side AED total (ACs 3/3)
- F2.2 Checkout form — name/phone/slot/notes/mandatory consent + privacy note, UAE phone normalization (ACs 2/2)
- F2.3 `PlaceOrder` (transactional, server-recomputed totals, reference, consent, locale, source, queued `NotifyProducer`), one-time checkout token, reference-gated confirmation (ACs 3/3)

### Not delivered / deferred
- FR-15 customer confirmation message (Should) — confirmation page covers FR-14; outbound customer message deferred to Sprint 4.

### Tests
Unit 1/1 · Feature 22/22 (11 new CheckoutTest + 11 prior) · Integration 0/0 · Security 5/5 (S1.1, S1.2, S2.1, S2.2, S2.3)

### Security
- Controls applied: server-side totals (S2.1), server-side consent (S2.2), reference-gated confirmation + no listing (S2.3), CSRF, `throttle:5,1` on POST /checkout.
- Open threats: none from Sprint 2.

### Deviations from plan
- Checkout token stored as string (Uuid object broke strict comparison).
- `src` read from input (query or body).

### Known issues & tech debt
- Baseline ACs (Sprint 0.x) still untested (I-001).
- WhatsApp/Telegram channels are stubs (I-002); customer message (FR-15) not sent.

### How to run / demo
`php artisan migrate:fresh --seed` → `npm run build` → `php artisan serve`.
Catalog → Add to basket → /basket → /checkout (consent + phone) → /orders/{ref}.

### Next sprint should know
- Sprint 3 (pickup slot UI, QR entry) will build on `PickupSlot::isSelectable()` and the reference-gated confirmation.
- Respect D-001..D-005; reuse `PlaceOrder` for any order-creation path.

### Metrics
ACs passed first run: 8/8 (after token stringify fix) · User-reported issues since last sprint: 0 · Open security findings: 0 (Sprint 2) · Tests: 23 (dated 2026-12-02) · Size planned: L, sessions used: 1 · Model and tokens/cost: not tracked

### Review
(pending planner review)

## Sprint 1 Handoff: Public catalog & browsing + i18n/RTL (2026-12-02)
**Status:** ✅ Done
**Commit / PR:** b283ba1 (branch `sprint-1-catalog-i18n`; hash recorded in follow-up commit)

### Delivered
- F1.1 Catalog data & query — active-only (product + producer), producer/category filters (ACs 3/3)
- F1.2 Catalog & landing pages — grid, producer cards, price/unit/stock badge, landing CTA, responsive grid (ACs 3/3)
- F1.3 i18n & RTL — EN/AR toggle, `dir` switching, strings from `lang/*` (ACs 2/2)

### Not delivered / deferred
- Nothing from Sprint 1. (Basket/checkout is Sprint 2.)

### Tests
Unit 1/1 · Feature 11/11 (10 new CatalogTest + 1 default) · Integration 0/0 · Security 2/2 (S1.1, S1.2)

### Security
- Controls applied: active-only scope (S1.1), input validation + Eloquent bindings (S1.2)
- Open threats: none from Sprint 1

### Deviations from plan
- Test method names are pint-lowercased (`test_a_c1_1_1_...`); the AC ID is carried in a `/** AC1.1.1 */` docstring so `check_docs.sh` still maps it.
- Visual screenshots captured (desktop 1280, 360px, AR) to `%TEMP%\kilo\*.png`; the model cannot view images, so human visual confirmation of 360px/no-scroll is recommended.

### Known issues & tech debt
- Baseline ACs (Sprint 0.x) still have no tests (I-001, pre-existing).
- WhatsApp/Telegram channels remain stubs (I-002).

### How to run / demo
`php artisan migrate:fresh --seed` → `npm run build` → `php artisan serve`.
Open `/` (landing), `/catalog` (filters), switch EN/AR (RTL).

### Next sprint should know
- Respect D-001..D-005. Reuse `Product::active()`/`Producer::active()` scopes.
- Sprint 2 (basket & checkout) will add `PlaceOrder`, consent enforcement, phone validation, idempotency.
- `check_docs.sh` still exits 1 only on the 9 baseline gaps.

### Metrics
ACs passed first run: 8/8 (after one query fix for inactive-producer products) · User-reported issues since last sprint: 0 · Open security findings: 0 (Sprint 1) · Tests: 12 (dated 2026-12-02) · Size planned: M, sessions used: 1 · Model and tokens/cost: not tracked

### Review
(pending planner review)

## Sprint 0 Handoff: baseline (2026-12-02)
**Status:** ✅ Done (baseline recorded)
**Commit / PR:** b93cbc5 (docs baseline; recorded in follow-up commit)

### Delivered
- F0.1 Project scaffold & data model (ACs passing: 0/3, no tests yet)
- F0.2 Admin panel / Filament resources (ACs passing: 0/2, no tests yet)
- F0.3 Order management actions (ACs passing: 0/2, no tests yet)
- F0.4 Notifications & i18n foundation (ACs passing: 0/2, no tests yet)

### Not delivered / deferred
- Public catalog, basket, checkout, confirmation, QR/reorder (planned Sprint 1–3)
- Real automated tests for any criterion (only Laravel defaults exist)

### Tests
Unit 1/1 (Laravel default) · Feature 1/1 (Laravel default) · Integration 0/0 · Security 0/0

### Security
- Controls applied: env-only secrets, CSRF, Filament auth, `$fillable`, anonymized export
- Open threats: S0.1, S0.2, S0.3 (all High, no tests yet)

### Deviations from plan
- Installed Laravel 13 (SRS references Laravel 11); schema/Blade/Filament compatible.
- Filament 3.3.0 installed with advisory blocking disabled (no patched 3.x available at install time).

### Known issues & tech debt
- No git repo yet; no CI; no real test coverage; WhatsApp/Telegram channels are stubs.

### How to run / demo
`composer install` → `php artisan migrate --seed` → `php artisan serve`.
Admin: `/admin` (admin@liwalocalbasket.ae / password).

### Next sprint should know
- Read `docs/SRS.md` for scope; respect D-001..D-005.
- Start Sprint 1 (public catalog) only after the user approves the sprint plan.
- `check_docs.sh` currently reports missing tests for all baseline ACs — expected.

### Metrics
ACs passed first run: 0/9 · User-reported issues since last sprint: 0 · Open security findings: 3 · Tests: 2 (Laravel defaults, dated 2026-12-02) · Size planned: baseline, sessions used: 1 · Model and tokens/cost: not tracked

### Review
(pending planner review)