# Decisions

## D-001 Stack and hosting (2026-12-02)
**Decision:** Laravel 13 monolith (Blade + Tailwind v4) + SQLite + Filament 3, self-hosted.
**Why:** Keeps the 19-day budget intact (one deployable, no SPA, no proprietary SaaS);
open-source and portable per SRS C-01/NFR-14. SQLite is file-based for the MVP with a
PostgreSQL-ready schema.
**Rejected alternatives:** Separate SPA + API (extra work), hosted proprietary stack
(violates C-01), PostgreSQL now (unneeded for pilot scale).
**Status:** Active

## D-002 Producers have no accounts in the MVP (2026-12-02)
**Decision:** Admin manages producer records and relays orders; producers are notified
via WhatsApp/email only.
**Why:** Removes ~3 days of auth/onboarding work; defensible MVP boundary (SRS §2.2).
**Rejected alternatives:** Producer self-service logins (out of scope, SRS §9).
**Status:** Active

## D-003 No online payments in the MVP (2026-12-02)
**Decision:** Payment is cash or bank transfer at pickup; no card data stored.
**Why:** SRS C-07/FR-46; avoids PCI scope and refund/escrow flows.
**Rejected alternatives:** Online payment gateway (out of scope, SRS §9).
**Status:** Superseded by D-006 (2026-12-02)

## D-006 Online card payments via Stripe (optional) (2026-12-02)
**Decision:** Add Stripe hosted Checkout as an optional payment method; card data never
touches our servers (hosted page), the amount is computed server-side in AED, and a
signature-verified webhook marks the order paid. Cash/transfer at pickup remains the default.
**Why:** Pilot needs to accept card payments; Stripe is available to UAE trade-licence
holders, has an official Laravel ecosystem, no monthly fee, and keeps PCI scope at SAQ-A
(FR-46 still holds — no card data stored).
**Rejected alternatives:** Telr / Network International / Checkout.com (custom integration,
enterprise onboarding); storing card data (violates FR-46).
**Status:** Active

## D-004 Anonymized export is the only order data published (2026-12-02)
**Decision:** Evidence export anonymizes name/phone by design (FR-44/45).
**Why:** Data-protection compliance (C-04); avoids disqualification risk.
**Rejected alternatives:** Manual copy-paste redaction (error-prone).
**Status:** Active

## D-005 Pluggable notification channels (2026-12-02)
**Decision:** One `NotificationChannel` interface with WhatsApp/email/Telegram, chosen
by `NOTIFICATION_CHANNEL`.
**Why:** Pilot must not stop if a gateway fails (SRS FR-27, risk mitigation).
**Rejected alternatives:** Hard-wired WhatsApp only (single point of failure).
**Status:** Active