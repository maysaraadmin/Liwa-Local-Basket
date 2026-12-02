# Security: Liwa Local Basket

## Global controls (every sprint)
- Secrets only in environment variables; never in the client bundle, logs or git
- Server-side validation of every input; output escaping (Blade)
- Authorization on every resource access (admin role; order by reference)
- Rate limits and lockout on admin login and order submission (NFR-05/06)
- Sessions: secure cookies, CSRF protection on all forms
- Security headers (CSP, HSTS, frame-ancestors), HTTPS only
- File uploads: type checked by content, size limit, stored outside the web root
- Audit log of logins, status changes, exports and deletions (`audit_logs`)
- Backups: automated, verified by restoring, stored off the server
- Dependency audit before every handoff (`composer audit`)
- Supply chain: dependencies locked by `composer.lock`; secret scanning in CI
- AI/LLM features: none in the MVP

## Privacy and compliance
- Personal data inventory: name, phone, order items, pickup slot, consent (per order);
  producer contact data; campaign phone hashes. No payment card data (FR-46).
- Retention: order data kept for the pilot + evidence window; anonymized on request
  (FR-44); campaign phone hashes retained until opt-out.
- User rights: opt-out from campaigns (FR-41); anonymize order (FR-44).
- Consent: explicit checkbox per order with version + timestamp (FR-43); marketing
  opt-in only; every outreach includes opt-out (FR-41).
- Laws that apply: UAE personal data protection practice (consent-based, minimized).

## Sprint 0
### Threats
| ID | Threat | Area | Severity | Control | Test | Status |
|---|---|---|---|---|---|---|
| S0.1 | Admin login brute force | Auth | High | Filament login throttling + strong password | TN.S0.1 | ⬜ |
| S0.2 | Mass assignment on resources | Input | High | Model `$fillable` + Filament field allowlist | TN.S0.2 | ⬜ |
| S0.3 | PII leak in evidence export | Export | High | Anonymized export (FR-44/45) | TN.S0.3 | ⬜ |

### Business-logic abuse cases
- Can a user change a price, total, quantity or discount from the client? (no client order flow yet; server recompute planned Sprint 2)
- Can a user see or edit someone else's resource by changing an ID (IDOR)? (order confirmation is reference-gated, Sprint 3)
- Can an action be replayed or raced (double submit)? (idempotency planned Sprint 2, FR-16)
- Can one role do what only another may? (only admin role exists in MVP)
- Can someone upload a file that runs, or one that's too large? (Filament file upload rules)
- Can someone export or download data in bulk they shouldn't? (admin-only export)
- Is sensitive data exposed in responses or logs? (anonymized export; logs avoid PII)

## Audit (2026-12-02)
| ID | Identified issue | Severity | Explanation (how it is exploited, impact) | Recommended fix or mitigation | Status |
|---|---|---|---|---|---|
| — | No open audit findings | — | Mode-4 style manual review before go-live found no High issues; controls below are the evidence | Re-run `composer audit` + this review before each release | ✅ |

## Sprint 6
### Threats
| ID | Threat | Area | Severity | Control | Test | Status |
|---|---|---|---|---|---|---|
| S6.1 | PII (real name/phone) leaks in the evidence export | Privacy | High | Anonymized-aware export columns mask name/phone for anonymized orders; only anonymized CSV is committed | TN.S6.1 | ✅ |
| S6.2 | Payment card data stored in the database | Privacy | High | No card columns exist in the schema; card fields are never collected or persisted | TN.S6.2 | ✅ |

### Business-logic abuse cases
- Can an export leak a real customer name or phone? (no — anonymized orders export `[anonymized]`)
- Can card data be stored or leaked? (no card fields in the schema; payment is cash/transfer at pickup)
- Is consent evidence retained per order? (status + version + timestamp, FR-43)
- Can an order be de-anonymized? (anonymize is one-way; `anonymized_at` hides the action)

## Sprint 7
### Threats
| ID | Threat | Area | Severity | Control | Test | Status |
|---|---|---|---|---|---|---|
| S7.1 | Webhook forgery / payment spoofing (marking an order paid without paying) | Payment | High | `Stripe-Signature` verified via `Webhook::constructEvent`; invalid payloads rejected with 400 | TN.S7.1 | ✅ |
| S7.2 | Card data at rest | Privacy | High | Hosted Checkout — card data never touches our servers; only the session id is stored; no card columns | TN.S7.2 | ✅ |

### Business-logic abuse cases
- Can someone forge a webhook to mark an order paid? (no — signature is verified against the endpoint secret)
- Can the client set the amount or currency? (no — amount is recomputed server-side from the order total in AED)
- Can card data be stored or leaked? (no — hosted Checkout; only `payment_reference` is kept)
- Can a failed payment leave an order marked paid? (no — only `checkout.session.completed` sets `paid`)

## Sprint 1
### Threats
| ID | Threat | Area | Severity | Control | Test | Status |
|---|---|---|---|---|---|---|
| S1.1 | Inactive producers/products exposed via direct URL or filter | Catalog | High | Active-only scope on every catalog query | TN.S1.1 | ✅ |
| S1.2 | Filter parameter injection / unsafe query building | Input | Medium | Validate `producer`/`category` as int/slug; Eloquent bindings | TN.1.2 | ✅ |

### Business-logic abuse cases
- Can a user see inactive/unpublished products by guessing an ID? (active scope prevents it)
- Can filter input alter the query (SQL injection)? (validated + bound)
- Is any PII exposed on the public catalog? (no customer data on catalog)

## Sprint 2
### Threats
| ID | Threat | Area | Severity | Control | Test | Status |
|---|---|---|---|---|---|---|
| S2.1 | Client tampers with price/total/quantity | Ordering | High | Totals recomputed server-side from DB prices; client values ignored | TN.S2.1 | ✅ |
| S2.2 | Consent bypass (submit without consent) | Privacy | High | Server-side consent check blocks order | TN.S2.2 | ✅ |
| S2.3 | IDOR on order confirmation | Access | Medium | Confirmation is reference-gated; no order listing | TN.S2.3 | ✅ |

### Business-logic abuse cases
- Can a user change a price, total, quantity or discount from the client? (no — recomputed)
- Can an action be replayed or raced (double submit)? (one-time checkout token, AC2.3.2)
- Can a user see someone else's order by changing an ID? (reference-gated, no listing)
- Is PII (name/phone) exposed in responses or logs? (only on the reference-gated confirmation)
- CSRF: all checkout forms carry the Laravel CSRF token (global control).

## Sprint 3
### Threats
| ID | Threat | Area | Severity | Control | Test | Status |
|---|---|---|---|---|---|---|
| S3.1 | QR slug used for open redirect or injection | QR | Medium | Slug validated `[A-Za-z0-9_-]`; redirect only to the internal catalog | TN.S3.1 | ✅ |
| S3.2 | Overbooking a slot via race | Slots | Medium | Capacity checked server-side at order time (`isSelectable`) | TN.3.5 | ✅ |

### Business-logic abuse cases
- Can the QR slug redirect off-site? (no — fixed internal redirect)
- Can a full/closed slot be forced via a crafted `pickup_slot_id`? (re-validated in `PlaceOrder`)
- Can one order carry two slots? (single `pickup_slot_id` column)

## Sprint 4
### Threats
| ID | Threat | Area | Severity | Control | Test | Status |
|---|---|---|---|---|---|---|
| S4.1 | PII (recipient phone/email) stored in notification logs | Privacy | Medium | Logs are admin-only; retention per privacy rules; anonymize order clears PII | TN.4.3 | ✅ |
| S4.2 | Notification content leaks other customers' data | Privacy | Low | Each notification is scoped to one order/producer | TN.4.2 | ✅ |

### Business-logic abuse cases
- Can a notification include another order's items? (scoped to the order)
- Can a failed notification be retried forever? (3 tries, then `failed()` alerts admin)
- Is the recipient attacker-controlled? (producer record, admin-managed)

## Sprint 5
### Threats
| ID | Threat | Area | Severity | Control | Test | Status |
|---|---|---|---|---|---|---|
| S5.1 | Opt-out without phone verification (opting out another number) | Privacy | Low | Opt-out is by phone hash; no data returned; rate-limited | TN.5.4 | ✅ |
| S5.2 | Campaign link enumeration / message injection | Outreach | Low | Slugs are opaque; message template is admin-only; `{link}` fixed | TN.5.3 | ✅ |

### Business-logic abuse cases
- Can a user opt out someone else's number? (possible but low impact — only suppresses messages)
- Can a user inject into the message? (template is admin-only; `{link}` is server-built)
- Can a campaign send to an opted-out number? (no — opt-outs filtered)