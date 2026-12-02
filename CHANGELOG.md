# Changelog

All notable changes to Liwa Local Basket are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com); versions are semantic.

## v1.0.0 - 2026-12-02

First pilot release (Al Dhafra producer pre-orders, bilingual EN/AR, festival pickup).

### Added
- Public bilingual catalog and landing page with producer/category filters and RTL (Sprint 1)
- Session basket and guest checkout with mandatory consent, UAE phone normalization,
  server-recomputed totals and one-time idempotency token (Sprint 2)
- Pickup slot selection (closed/full excluded), QR entry point and reference-gated
  confirmation with full pickup details (Sprint 3)
- Per-producer queued notifications with retry, failure alert and manual resend (Sprint 4)
- Reorder campaigns with trackable links, click/order events and phone-hash opt-out (Sprint 5)
- Privacy/evidence: consent versioning, admin anonymize, anonymized-only CSV export,
  no payment card data, checkout privacy note (Sprint 6)
- Admin dashboard counts incl. failed notifications (FR-35, NFR-16)
- Go-live checklist and operations runbook (`docs/Go_live_checklist.md`, `docs/Operations.md`)

### Security
- Anonymized evidence export (S6.1) and no card-data storage (S6.2), both test-covered.
- Dependency audit clean at release (`composer audit`).

### Known limitations
- WhatsApp/Telegram notification channels are stubs; email is the working channel.
- FR-15 (outbound customer message) and FR-42 (recurring farm box page) deferred.
- No CI yet (D-001).