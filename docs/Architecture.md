# Architecture: Liwa Local Basket

## Components
| Component | Job | Talks to | Code |
|---|---|---|---|
| Public web (Blade + Tailwind) | Catalog, basket, checkout, confirmation, QR/reorder pages | Controllers → Eloquent | `routes/web.php` (public routes to be added in Sprint 1–3) |
| Admin panel (Filament 3) | CRUD producers, products, slots, orders, campaigns; order actions; export | Eloquent | `app/Filament/Resources/OrderResource.php` |
| Domain model (Eloquent) | Entities, relationships, casts, scopes | SQLite | `app/Models/Order.php` |
| Queue worker | Async producer notifications | Notification channels | `app/Jobs/NotifyProducer.php` |
| Notification channels | Pluggable WhatsApp/email/Telegram delivery | External gateways / SMTP | `config/services.php` |
| i18n | EN/AR catalogs + RTL | Blade views | `lang/en/messages.php` |
| Seeder | Demo catalog, slots, campaign, admin | Eloquent | `database/seeders/DatabaseSeeder.php` |

```mermaid
flowchart LR
  Browser --> Public[Blade + Tailwind]
  Public --> Ctrl[Controllers]
  Ctrl --> Model[Eloquent / SQLite]
  Admin[Filament /admin] --> Model
  Ctrl --> Job[NotifyProducer job]
  Job --> Channel[Notification channel]
  Channel --> Gateway[WhatsApp / SMTP / Telegram]
```

## Data model
Entities (fields per `docs/SRS.md` §6.1). Owner is the admin in the MVP; customers
own their order by reference.

- **producers**: name_en/ar, contact, phone, email, license_ref, photo, partnership_proof, is_active (soft deletes)
- **categories**: name_en/ar, slug, sort_order
- **products**: producer_id, category_id, name_en/ar, description_en/ar, price_aed, unit, image, stock_status, is_active (soft deletes)
- **pickup_locations**: name_en/ar, address, qr_slug (unique), is_active
- **pickup_slots**: pickup_location_id, date, start/end time, capacity (nullable), is_closed
- **orders**: reference (unique), customer_name/phone, consent_given/version/at, pickup_slot_id, status, locale, source_qr_slug, total_aed, anonymized_at
- **order_items**: order_id, product_id, producer_id, quantity, unit_price_aed, line_total_aed
- **notification_logs**: order_id, producer_id, channel, recipient, status, attempts, error, sent_at
- **campaigns**: name, message_template, audience_type, audience_filter (json), slug, sent_at
- **campaign_events**: campaign_id, event_type, customer_phone_hash, order_id, occurred_at
- **audit_logs**: user_id, model_type, model_id, action, changes (json), created_at

Indexes: unique on `orders.reference`, `producers.license_ref`, `pickup_locations.qr_slug`,
`campaigns.slug`; foreign keys on all relations.

## API contracts
No JSON API in the MVP. Public web routes (to be built in Sprint 1–3), from SRS §7.1:
`GET /`, `/catalog`, `/catalog/{producer}`, `/basket`, `/checkout` (GET/POST),
`/orders/{reference}`, `/qr/{slug}`, `/reorder/{slug}`, `POST /reorder/{slug}/opt-out`.

## Integrations
| Service | For | Failure mode | Keys |
|---|---|---|---|
| SMTP (Laravel Mail) | Producer/customer email | Logged as failed; admin relays manually | `MAIL_*` |
| WhatsApp gateway (self-hosted) | Producer notifications | Channel reports failed; fallback to email/manual | `WHATSAPP_ENDPOINT`, `WHATSAPP_TOKEN` |
| Telegram bot (optional) | Producer notifications | Channel reports failed; fallback | `TELEGRAM_BOT_TOKEN` |

## Non-functional targets
| ID | Target | Measured by | Proved in |
|---|---|---|---|
| NFR-1 | Public catalog responds < 1 s server-side, TTFB < 500 ms | Laravel logs / Lighthouse | Operations.md |
| NFR-2 | Order submission < 2 s excluding queued notifications | App timing logs | Operations.md |
| NFR-3 | ≥ 200 orders/day and 50 concurrent users | Load test at go-live | Operations.md |
| NFR-4 | 99% uptime during pilot (11–19 Dec) | Uptime monitor | Operations.md |
| NFR-5 | Lose at most 24 h of data (RPO) | Backup schedule + restore drill | Operations.md |
| NFR-6 | Back up within 4 h of server loss (RTO) | Timed restore drill | Operations.md |