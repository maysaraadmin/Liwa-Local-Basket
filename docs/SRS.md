# Software Requirements Specification (SRS)
## Liwa Local Basket — Al Dhafra Producer Ordering & Repeat-Customer Platform

| Field | Value |
|---|---|
| **Document version** | 1.0 |
| **Status** | Draft for build |
| **Product** | Liwa Local Basket |
| **Track** | Tatweer Hackathon Edition 2 — Community |
| **Stack** | Laravel (MIT) + Blade + Tailwind CSS (MIT) + SQLite + Filament (MIT) |
| **Standard basis** | IEEE 830-style structure, adapted for a 19-day MVP |
| **Submission language** | English (all artifacts open source) |

---

## 1. Introduction

### 1.1 Purpose
This SRS defines the functional and non-functional requirements for **Liwa Local Basket**, a web-based pre-order and festival-pickup service for local producers in Al Dhafra, with a post-festival reorder channel. It is the build contract for the development team and the basis for the Milestone 3 test plan.

### 1.2 Scope
The system allows visitors and residents to browse a curated catalog of products from licensed Al Dhafra producers, place an order for festival pickup, and receive a reorder prompt after the festival. Producers are notified of each order. An administrator manages producers, products, pickup slots, and order fulfilment.

**The system is an MVP.** It does not include online payments, delivery logistics, cold chain, native mobile apps, or multi-vendor self-service onboarding.

### 1.3 Intended audience
Development team, hackathon judges (novelty/proof/impact/sustainability), partner producers, and future maintainers.

### 1.4 Definitions

| Term | Meaning |
|---|---|
| **Producer** | A licensed local farm, family business, or cooperative supplying products |
| **Basket** | A curated set of products from one producer, ordered as a unit |
| **Pickup slot** | A scheduled time window at a physical pickup point |
| **Reorder channel** | Post-festival WhatsApp/email broadcast linking to a repeat order |
| **Admin** | Hackathon team member operating the back office |
| **MVP** | Minimum viable product submitted on 19 Dec |

### 1.5 References
- Tatweer Hackathon Edition 2 briefing email (tracks, milestones, judging, fair play)
- Laravel 11 documentation; Filament 3 documentation; Tailwind CSS documentation
- UAE personal data protection practice — consent-based, data-minimized collection

---

## 2. Overall Description

### 2.1 Product perspective
A standalone, self-hostable Laravel monolith. No dependency on proprietary SaaS for core functionality. WhatsApp delivery is via a self-hosted open-source gateway **or** a documented fallback (email/Telegram) so the pilot is never blocked by integration issues.

### 2.2 User classes and characteristics

| Actor | Description | Technical skill | Access |
|---|---|---|---|
| **Visitor / Customer** | Festival attendee or resident ordering products | Low; mobile-first | Public web, no account |
| **Admin / Operator** | Hackathon team member; also the youth operator role in the sustainability story | Medium | Authenticated `/admin` |
| **Producer** | Supplies products, fulfils at pickup | Low | No login in MVP; notified via WhatsApp/email |
| **Judges / Public** | Review repository and live demo | Medium | Read-only |

> **Design decision:** Producers do **not** get accounts in the MVP. Admin manages their records and relays orders. This removes ~3 days of auth/onboarding work and is defensible in the deck as the correct MVP boundary.

### 2.3 Operating environment
- Server: PHP 8.2+, Laravel 11, SQLite (file-based) for MVP; PostgreSQL-ready schema.
- Client: modern mobile and desktop browsers; must work on low-bandwidth 3G.
- Languages: **English and Arabic**, with correct RTL rendering.
- Hosting: any VPS or PaaS that runs PHP; must be self-hostable.

### 2.4 Design and implementation constraints
- **C-01** All components must be open-source licensed (MIT/Apache/BSD/AGPL) and self-hostable.
- **C-02** All submitted artifacts and UI copy must be in English (Arabic is an additional supported locale).
- **C-03** Only **shelf-stable** products from **licensed** producers may be listed.
- **C-04** Personal data collected only with explicit consent; names removed from submitted evidence.
- **C-05** Every commit must originate from a registered team member.
- **C-06** Single GitHub repository for the Community track; a separate repo is required only if another track is entered.
- **C-07** No online payment processing in the MVP; payment is cash or bank transfer at pickup.

### 2.5 Assumptions and dependencies
- **A-01** At least 3 producers agree to participate and provide written proof of partnership.
- **A-02** A physical pickup point and a QR card location are secured before the pilot.
- **A-03** Admin has a working phone number on WhatsApp Business for confirmations.
- **A-04** Products are collected from producers before the pickup window opens.

---

## 3. Functional Requirements

Priority uses MoSCoW. Every requirement has an ID for traceability to the test plan (§8).

### 3.1 Catalog and browsing

| ID | Requirement | Priority |
|---|---|---|
| **FR-01** | The system shall display a public catalog page listing active producers and their active products. | Must |
| **FR-02** | Each product shall display name (EN/AR), short description, price, unit, producer name, and image. | Must |
| **FR-03** | The catalog shall be filterable by producer and by category (dates, honey, dairy, crafts, spices). | Should |
| **FR-04** | The interface shall support English and Arabic, with automatic RTL layout for Arabic. | Must |
| **FR-05** | The catalog shall render usefully on a 360px-wide viewport and load in under 3s on 3G. | Must |
| **FR-06** | Inactive products and producers shall not appear publicly. | Must |
| **FR-07** | Stock availability shall be displayed as Available / Limited / Sold out, manually set by admin. | Should |

### 3.2 Ordering

| ID | Requirement | Priority |
|---|---|---|
| **FR-08** | A customer shall add one or more products with quantities to a basket without creating an account. | Must |
| **FR-09** | The system shall display a running basket total in AED. | Must |
| **FR-10** | The checkout form shall collect: full name, phone number, pickup slot, optional notes, and a **mandatory consent checkbox**. | Must |
| **FR-11** | The phone number shall be validated in UAE format with normalization (e.g. `05x…` and `+9715x…` accepted). | Must |
| **FR-12** | Order submission shall be blocked if consent is unchecked. | Must |
| **FR-13** | The system shall prevent submission of an empty basket or a quantity below 1. | Must |
| **FR-14** | On success, the system shall display an order reference and a confirmation summary. | Must |
| **FR-15** | The customer shall receive a confirmation message (WhatsApp where configured, otherwise SMS/email) containing the order reference and pickup details. | Should |
| **FR-16** | The system shall prevent duplicate submission on double-click (idempotency via token or unique request guard). | Must |
| **FR-17** | Each order shall record a status: `pending`, `confirmed`, `ready`, `fulfilled`, `cancelled`. | Must |
| **FR-18** | The system shall record order creation timestamp, source QR slug, and locale used. | Should |

### 3.3 Pickup slots

| ID | Requirement | Priority |
|---|---|---|
| **FR-19** | Admin shall create pickup locations with name, address, and a short QR slug. | Must |
| **FR-20** | Admin shall create pickup slots with date, start/end time, location, and optional capacity. | Must |
| **FR-21** | Closed or full slots shall not be selectable by customers. | Must |
| **FR-22** | The customer shall select exactly one pickup slot per order. | Must |

### 3.4 Producer notification

| ID | Requirement | Priority |
|---|---|---|
| **FR-23** | On order creation, the system shall send a notification to the relevant producer containing order reference, items, quantities, and pickup slot. | Must |
| **FR-24** | Notification delivery shall be asynchronous (queued) so form submission is not blocked. | Must |
| **FR-25** | The system shall log every notification attempt with channel, recipient, status, and error. | Must |
| **FR-26** | On notification failure, the system shall retry up to 3 times with backoff, then alert the admin. | Should |
| **FR-27** | The notification channel shall be pluggable (WhatsApp gateway, email, Telegram) selected by configuration. | Should |
| **FR-28** | Admin shall be able to re-send a notification manually from the order record. | Must |

### 3.5 Administration (Filament)

| ID | Requirement | Priority |
|---|---|---|
| **FR-29** | `/admin` shall be protected by authentication; no public registration. | Must |
| **FR-30** | Admin shall CRUD producers with name, contact, license reference, photo, active flag, and partnership-proof flag. | Must |
| **FR-31** | Admin shall CRUD products with bilingual fields, price, unit, category, image, stock status, and active flag. | Must |
| **FR-32** | Admin shall view orders with filters by status, pickup slot, producer, and date. | Must |
| **FR-33** | Admin shall update order status with a single action and record who changed it and when. | Must |
| **FR-34** | Admin shall export orders to CSV for evidence and reporting. | Must |
| **FR-35** | The admin dashboard shall show counts: orders today, pending orders, total AED value, active producers. | Should |
| **FR-36** | Admin shall generate and download a printable QR code image per pickup location and per product. | Should |

### 3.6 Reorder / post-festival retention

| ID | Requirement | Priority |
|---|---|---|
| **FR-37** | The system shall store consented customer phone numbers for reorder outreach. | Must |
| **FR-38** | Admin shall define a reorder campaign with a message template and target audience (all, by producer, by product). | Must |
| **FR-39** | The system shall generate a trackable reorder link per campaign. | Must |
| **FR-40** | The system shall record campaign sends, link clicks, and resulting orders. | Should |
| **FR-41** | Every outreach message shall include an opt-out instruction; opting out shall exclude the customer from all future campaigns. | Must |
| **FR-42** | The system shall support a recurring "farm box" pre-order page as a post-hackathon path. | Could |

### 3.7 Privacy, consent, and evidence

| ID | Requirement | Priority |
|---|---|---|
| **FR-43** | The system shall store consent status, timestamp, and the exact consent wording version per order. | Must |
| **FR-44** | The system shall provide an admin action to **anonymize** an order (replace name and phone with placeholders) for public evidence export. | Must |
| **FR-45** | The anonymized CSV export shall be the only order data committed to the public repository. | Must |
| **FR-46** | The system shall not store payment card data of any kind. | Must |
| **FR-47** | The system shall display a short privacy note on the checkout form describing purpose and retention. | Should |

---

## 4. Non-Functional Requirements

| ID | Category | Requirement |
|---|---|---|
| **NFR-01** | Performance | Public catalog page responds in < 1s server-side; TTFB < 500ms on VPS. |
| **NFR-02** | Performance | Order submission completes in < 2s excluding queued notifications. |
| **NFR-03** | Scale | System supports at least 200 orders/day and 50 concurrent users without change (adequate for pilot). |
| **NFR-04** | Availability | 99% uptime during the pilot window (11–19 Dec); daily database backup. |
| **NFR-05** | Security | HTTPS enforced; CSRF protection on all forms; rate limiting on order submission (e.g. 5/min/IP). |
| **NFR-06** | Security | Admin login rate-limited; strong password policy; no credentials in the repository. |
| **NFR-07** | Security | All user input validated and escaped; mass-assignment protected; no raw SQL. |
| **NFR-08** | Usability | A first-time user completes an order in ≤ 90 seconds on mobile without instruction. |
| **NFR-09** | Accessibility | Semantic HTML, labels on all inputs, ≥ 4.5:1 contrast, keyboard-navigable forms, visible focus states. |
| **NFR-10** | i18n | All UI strings externalized to translation files; no hard-coded copy in views. |
| **NFR-11** | RTL | Arabic locale sets `dir="rtl"` and mirrors layout correctly. |
| **NFR-12** | Maintainability | PSR-12 compliance; Laravel Pint formatting; feature tests for the order flow. |
| **NFR-13** | Testability | Order placement, consent enforcement, and notification dispatch covered by automated tests. |
| **NFR-14** | Portability | Runs via `composer install` + `php artisan migrate --seed` on any PHP 8.2 host; documented in README. |
| **NFR-15** | Licensing | All dependencies OSI-approved; dependency licenses listed in `docs/ai-tools.md` / `docs/stack.md`. |
| **NFR-16** | Observability | Application logs capture order events and notification failures; admin sees failure alerts. |
| **NFR-17** | Data minimization | Only name, phone, slot, items, and consent are stored; no device tracking beyond aggregate QR slug counts. |

---

## 5. System Architecture

### 5.1 Component view

```
[Browser / QR scan]
        |
        v
[Laravel Blade + Tailwind]  --(public routes)-->  [Controllers]
                                                        |
                        +-------------------------------+
                        |                               |
                   [Eloquent / SQLite]            [Queue Job]
                        |                               |
                   [Filament Admin]              [Notification Channel]
                                                  (WhatsApp gateway /
                                                   Email / Telegram)
```

### 5.2 Key design rules
1. **One monolith.** No separate SPA. Blade + Tailwind keeps the 19-day budget intact.
2. **Queue everything outbound.** Notifications go through `ShouldQueue` jobs so the customer's submission never waits on a third party.
3. **Config-driven channels.** A single `NotificationChannel` interface with WhatsApp, Email, and Telegram implementations; selected in `.env`.
4. **Manual middleware is acceptable.** If the WhatsApp gateway fails, admin relays the order by hand — the pilot must not stop.
5. **Anonymize before publish.** Evidence export is anonymized by design, not by copy-paste.

---

## 6. Data Model

### 6.1 Entities

**`producers`**
`id, name_en, name_ar, contact_name, phone, email, license_ref, photo_path, partnership_proof_path, is_active, notes, timestamps`

**`categories`**
`id, name_en, name_ar, slug, sort_order`

**`products`**
`id, producer_id → producers, category_id → categories, name_en, name_ar, description_en, description_ar, price_aed (decimal 8,2), unit, image_path, stock_status (enum: available|limited|sold_out), is_active, timestamps`

**`pickup_locations`**
`id, name_en, name_ar, address, qr_slug (unique), is_active, timestamps`

**`pickup_slots`**
`id, pickup_location_id → pickup_locations, date, start_time, end_time, capacity (nullable), is_closed, timestamps`

**`orders`**
`id, reference (unique, e.g. LLB-0001), customer_name, customer_phone, consent_given (bool), consent_version, consent_at, pickup_slot_id → pickup_slots, notes, status (enum), locale, source_qr_slug, total_aed (decimal 8,2), anonymized_at (nullable), timestamps`

**`order_items`**
`id, order_id → orders, product_id → products, producer_id → producers, quantity, unit_price_aed, line_total_aed, timestamps`

**`notification_logs`**
`id, order_id → orders, producer_id → producers, channel, recipient, status (enum: queued|sent|failed), attempts, error_message, sent_at, timestamps`

**`campaigns`**
`id, name, message_template, audience_type, audience_filter (json), slug (unique), sent_at, timestamps`

**`campaign_events`**
`id, campaign_id → campaigns, event_type (enum: sent|click|order), customer_phone_hash, order_id (nullable), occurred_at`

**`audit_logs`**
`id, user_id, model_type, model_id, action, changes (json), created_at`

### 6.2 Relationships
- Producer **1—N** Product
- Category **1—N** Product
- Pickup Location **1—N** Pickup Slot
- Order **1—N** Order Item
- Order **N—1** Pickup Slot
- Order **1—N** Notification Log
- Campaign **1—N** Campaign Event

### 6.3 Integrity rules
- `orders.reference` unique and generated server-side, never client-side.
- `order_items.quantity ≥ 1`; `line_total_aed = quantity × unit_price_aed` (recomputed server-side, never trusted from the client).
- `orders.total_aed = SUM(order_items.line_total_aed)` computed at submission.
- `orders.consent_given` must be `true` — enforced at validation and at database level.
- Deleting a producer or product must not orphan historical orders: use soft deletes or restrict.

---

## 7. Interface Requirements

### 7.1 Public routes

| Method | URI | Purpose |
|---|---|---|
| GET | `/` | Landing page with value proposition and CTA |
| GET | `/catalog` | Product listing, filters by producer/category |
| GET | `/catalog/{producer}` | Single producer page |
| GET | `/basket` | Basket review and totals |
| GET | `/checkout` | Checkout form (name, phone, slot, consent) |
| POST | `/checkout` | Submit order |
| GET | `/orders/{reference}` | Order confirmation (reference-gated, no listing) |
| GET | `/qr/{slug}` | QR entry point; records slug, redirects to catalog |
| GET | `/reorder/{slug}` | Campaign landing page |
| POST | `/reorder/{slug}/opt-out` | Opt-out endpoint |

### 7.2 Admin routes (Filament)
`/admin` — dashboard; resources for Producers, Categories, Products, Pickup Locations, Pickup Slots, Orders, Campaigns, Notification Logs.

### 7.3 Screen requirements

| Screen | Must contain |
|---|---|
| **Catalog** | Producer cards, product grid, price in AED, stock badge, language toggle, basket indicator |
| **Basket** | Line items, quantity edit, remove, total, continue CTA |
| **Checkout** | Name, phone, slot selector (disabled when closed/full), notes, **consent checkbox + privacy note**, submit |
| **Confirmation** | Order reference, item summary, pickup location, time, "save this reference" note |
| **Reorder page** | Curated basket, one-tap reorder, opt-out link |
| **Admin order view** | Customer, items, slot, status actions, resend notification, anonymize action |

---

## 8. Acceptance Criteria & Milestone 3 Test Plan

**Milestone 3 (15 Dec) requires a working core tested with at least 2 real people.** Each case below must be executed and recorded with a screenshot or timestamped note.

| Test ID | Scenario | Steps | Expected result | Covers |
|---|---|---|---|---|
| **T-01** | Browse catalog on mobile | Open `/catalog` on a 360px viewport | Products load, prices visible, no horizontal scroll | FR-01, FR-05 |
| **T-02** | Arabic locale | Switch to Arabic | Copy in Arabic, layout RTL, no overflow | FR-04, NFR-11 |
| **T-03** | Add to basket | Add 2 products, set qty 2 and 1 | Basket total = sum of line totals in AED | FR-08, FR-09 |
| **T-04** | Consent enforcement | Uncheck consent, submit | Submission blocked with clear message | FR-12 |
| **T-05** | Invalid phone | Enter `12345` | Validation error; valid `+9715…` accepted | FR-11 |
| **T-06** | Successful order | Complete checkout with valid data | Order reference shown, row created in `orders` | FR-10, FR-14, FR-17 |
| **T-07** | Duplicate guard | Double-click submit | Exactly one order created | FR-16 |
| **T-08** | Producer notification | Place order for producer A | Notification log = `sent`; producer confirms receipt | FR-23, FR-25 |
| **T-09** | Notification failure path | Disable gateway, place order | Order still created; log = `failed`; admin alerted; manual resend succeeds | FR-24, FR-26, FR-28 |
| **T-10** | Slot capacity | Fill a slot to capacity | Slot not selectable | FR-21 |
| **T-11** | Admin fulfilment | Set order to `fulfilled` | Status updates; audit entry recorded | FR-33 |
| **T-12** | Anonymized export | Run evidence export | CSV contains placeholders, no real names/phones | FR-44, FR-45 |
| **T-13** | Reorder campaign | Send campaign, click link, place order | Click and resulting order recorded | FR-38, FR-39, FR-40 |
| **T-14** | Opt-out | Opt out, then send campaign | Customer excluded | FR-41 |
| **T-15** | Real-user pilot | 2 real customers order and collect | Both confirm receipt; photos captured | FR-14, FR-17 |

**Pass condition for Milestone 3:** T-01 through T-08 and T-15 pass. T-09 is required for the final submission but may be verified on 16–17 Dec.

---

## 9. Out of Scope

Explicitly excluded from the MVP, and to be stated as such in the pitch deck:

- Online payment processing, escrow, or refunds
- Delivery, courier routing, or cold-chain handling
- Producer self-service accounts and dashboards
- Native iOS/Android applications
- Real-time inventory sync or POS integration
- Perishable or unlicensed goods
- Marketplace commission billing and invoicing automation
- Multi-region or multi-language beyond EN/AR

---

## 10. Traceability to Judging Criteria

| Judging criterion | Points | Where this SRS delivers it |
|---|---|---|
| **Novelty** | 25 | Curated Al Dhafra-only basket (FR-01–FR-07) + deliberate post-festival reorder loop (FR-37–FR-42), distinct from festival stalls, individual Instagram sellers, and generic grocery apps |
| **Proof** | 30 | Test plan §8 (T-01–T-15) produces orders, notifications, photos, and anonymized export (FR-34, FR-44, FR-45) |
| **Impact on Al Dhafra** | 25 | Producer income via confirmed orders; youth operator role in admin; retention after the season (FR-37–FR-40) |
| **Sustainability** | 20 | Config-driven channels (FR-27), portable self-hosted stack (NFR-14), commission/flat-fee model enabled by campaign and order reporting (FR-35, FR-40) |
| **Partnership bonus** | +10 | `producers.partnership_proof_path` (FR-30) and `/docs/partnership-proof/` |

---

## 11. Constraints, Risks, and Mitigations

| Risk | Impact | Mitigation |
|---|---|---|
| Producer no-shows at pickup | Failed pilot | Confirm stock the night before; one backup producer per category |
| WhatsApp gateway instability | No producer alert | Pluggable channels (FR-27); manual relay fallback; FR-28 resend |
| Too few real orders | Weak proof score | Pre-arrange 10 known buyers; place QR cards where foot traffic is |
| Scope creep into payments/delivery | Missed deadline | §9 out-of-scope list is binding for this version |
| Data-protection breach in evidence | Disqualification risk | Anonymized export only (FR-44, FR-45); consent recorded (FR-43) |
| Food safety incident | Reputational harm | Shelf-stable, licensed producers only (C-03) |
| Unregistered commits | Disqualification risk | Enforce §C-05; verify GitHub authorship before submission |

---

## 12. Milestone Mapping

| Date | Milestone | SRS deliverable due |
|---|---|---|
| 5 Dec | Check-in 1 | Team, track, problem statement (§1.2, §2.1) |
| 10 Dec | Check-in 2 | Plan + first work: catalog (FR-01–FR-06) and order form (FR-08–FR-12) live |
| 15 Dec | Milestone 3 | Tests T-01–T-08, T-15 executed with ≥ 2 real users |
| 19 Dec | Final submission | Full MVP, demo video (≤3 min), 8-slide deck, existing-solutions note, AI tools list, partnership proof, anonymized evidence |

All deadlines close at **23:59 UAE time**.

---

## 13. Appendices

### 13.1 Suggested Laravel implementation map

| Layer | Artifact |
|---|---|
| Models | `Producer`, `Category`, `Product`, `PickupLocation`, `PickupSlot`, `Order`, `OrderItem`, `NotificationLog`, `Campaign`, `CampaignEvent` |
| Public controllers | `CatalogController`, `BasketController`, `CheckoutController`, `OrderConfirmationController`, `QrRedirectController`, `ReorderController` |
| Actions | `PlaceOrder` (transactional: validate → compute totals → persist → dispatch), `AnonymizeOrder`, `SendCampaign` |
| Jobs | `NotifyProducer`, `SendCampaignMessage` (both `ShouldQueue`) |
| Contracts | `NotificationChannel` interface; `WhatsAppChannel`, `EmailChannel`, `TelegramChannel` |
| Filament resources | Producer, Product, Order, PickupSlot, Campaign, NotificationLog |
| Middleware | `SetLocale`, `EnsureConsent`, rate limiting on `POST /checkout` |
| Tests | Feature: checkout happy path, consent block, phone validation, duplicate guard, anonymized export. Unit: total calculation, consent versioning. |

### 13.2 Seed data for demo
3 producers, 8 products across 4 categories, 2 pickup locations, 6 pickup slots (2 closed for demo of FR-21), 1 demo campaign. Seed data must use **fictional or consented** producer names for the public repository.

### 13.3 Repository layout

```
/README.md
/docs/SRS.md
/docs/stack-and-licenses.md
/docs/existing-solutions.md
/docs/ai-tools.md
/docs/pitch-deck.pdf
/docs/partnership-proof/
/demo/demo-video.mp4
/app /routes /resources /database /tests
/evidence/orders-anonymized.csv
/evidence/pilot-photos/
/evidence/qr-scan-counts.md
```

### 13.4 Open questions to resolve by 6 Dec
1. Which WhatsApp gateway will be self-hosted, and is its license acceptable under C-01?
2. Is a SMS fallback needed for customers without WhatsApp?
3. Which single physical pickup point and QR location are confirmed, with whose permission?
4. Who owns the domain and server billing after the hackathon (sustainability answer)?
5. What commission or flat fee is modelled for the sustainability slide?