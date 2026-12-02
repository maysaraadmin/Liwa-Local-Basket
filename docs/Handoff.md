# Handoff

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