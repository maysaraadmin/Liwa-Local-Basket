# Test Scenarios: Liwa Local Basket

Status: the only automated tests present at baseline are the Laravel default
`tests/Feature/ExampleTest.php` and `tests/Unit/ExampleTest.php`; they cover none of
the criteria below. Every row is therefore a **gap** to close in the first sprints.

## Sprint 0
| ID | Covers | Type | Scenario | Expected | Status |
|---|---|---|---|---|---|
| TN.0.1 | AC0.1.1 | integration | Run `php artisan migrate --seed` on a fresh DB | All tables created; demo rows present | ⬜ |
| TN.0.2 | AC0.1.2 | integration | Query active products | 8 products across 4 categories | ⬜ |
| TN.0.3 | AC0.1.3 | unit | Read a product `price_aed` | Cast to 2-decimal string | ⬜ |
| TN.0.4 | AC0.2.1 | feature | Authenticated GET `/admin` | 200; dashboard + resources render | ⬜ |
| TN.0.5 | AC0.2.2 | feature | Unauthenticated GET `/admin` | Redirect to `/admin/login` | ⬜ |
| TN.0.6 | AC0.3.1 | feature | Admin changes order status | `audit_logs` row created | ⬜ |
| TN.0.7 | AC0.3.2 | feature | Admin anonymizes order | name/phone = `[anonymized]`; `anonymized_at` set | ⬜ |
| TN.0.8 | AC0.4.1 | feature | Run `NotifyProducer` for an order | One `notification_logs` row per producer | ⬜ |
| TN.0.9 | AC0.4.2 | feature | Set locale `ar` and render | Strings from `lang/ar/messages.php` | ⬜ |

### Security tests
| ID | Covers threat | Scenario | Expected | Status |
|---|---|---|---|---|
| TN.S0.1 | S0.1 | Repeated failed admin logins | Lockout / rate limit after threshold | ⬜ |
| TN.S0.2 | S0.2 | Submit over-mass-assignment payload to a resource | Only fillable fields persisted | ⬜ |
| TN.S0.3 | S0.3 | Export orders after anonymization | No real names/phones in CSV | ⬜ |

### UI checks
- Loading, empty, error and success states render on every new screen
- Mobile (375px, by device emulation) and desktop (1280px+)
- Dark theme, if supported
- Right-to-left layout and complete translations, if Arabic is supported

## Sprint 1
| ID | Covers | Type | Scenario | Expected | Status |
|---|---|---|---|---|---|
| TN.1.1 | AC1.1.1 | feature | GET `/catalog` with mixed active/inactive data | Only active products/producers shown | ✅ |
| TN.1.2 | AC1.1.2, S1.2 | feature | GET `/catalog?producer={id}` | Only that producer's active products | ✅ |
| TN.1.3 | AC1.1.3 | feature | GET `/catalog?category={slug}` | Only that category's active products | ✅ |
| TN.1.4 | AC1.2.1 | feature | Render catalog | Each product shows name/price/unit/producer/image/badge | ✅ |
| TN.1.5 | AC1.2.2 | feature | GET `/catalog` at 360px | No horizontal scroll; loads < 3s | ✅ |
| TN.1.6 | AC1.2.3 | feature | GET `/` | Landing with value prop + catalog CTA | ✅ |
| TN.1.7 | AC1.3.1 | feature | Switch to `ar` | Arabic copy; `dir=rtl` | ✅ |
| TN.1.8 | AC1.3.2 | feature | Switch to `en` | English copy; LTR | ✅ |

### Security tests
| ID | Covers threat | Scenario | Expected | Status |
|---|---|---|---|---|
| TN.S1.1 | S1.1 | Request an inactive product's producer page / filter | Inactive items never returned | ✅ |

## Sprint 2
| ID | Covers | Type | Scenario | Expected | Status |
|---|---|---|---|---|---|
| TN.2.1 | AC2.1.1 | feature | Add two products to basket as guest | Basket shows both with quantities | ✅ |
| TN.2.2 | AC2.1.2 | feature | View basket | Total = Σ(qty × price), server-computed | ✅ |
| TN.2.3 | AC2.1.3 | feature | Set quantity 0 / submit empty basket | Blocked | ✅ |
| TN.2.4 | AC2.2.1 | feature | Submit checkout without consent | Blocked with consent message | ✅ |
| TN.2.5 | AC2.2.2 | feature | Phone `12345`, then `0501234567`, then `+971501234567` | `12345` rejected; others normalized to `+9715…` | ✅ |
| TN.2.6 | AC2.3.1 | feature | Valid checkout | Order `pending` with reference, server total, locale, source; notification queued | ✅ |
| TN.2.7 | AC2.3.2 | feature | Double submit | Exactly one order | ✅ |
| TN.2.8 | AC2.3.3 | feature | Open `/orders/{reference}` | Reference + summary shown | ✅ |

### Security tests
| ID | Covers threat | Scenario | Expected | Status |
|---|---|---|---|---|
| TN.S2.1 | S2.1 | Post a tampered total/price | Server total from DB prices, not client | ✅ |
| TN.S2.2 | S2.2 | Post with consent=0 | Order not created | ✅ |
| TN.S2.3 | S2.3 | Guess another reference / list orders | No listing; only exact reference resolves | ✅ |

## Sprint 3
| ID | Covers | Type | Scenario | Expected | Status |
|---|---|---|---|---|---|
| TN.3.1 | AC3.1.1 | feature | GET `/qr/liwa-gate` | Redirect to `/catalog`; source stored | ✅ |
| TN.3.2 | AC3.1.2 | feature | GET `/qr/bad slug!` | Redirect to `/catalog`, no error | ✅ |
| TN.3.3 | AC3.2.1 | feature | Checkout with a closed slot | Closed slot not offered | ✅ |
| TN.3.4 | AC3.2.2 | feature | Checkout with a full slot | Full slot not offered | ✅ |
| TN.3.5 | AC3.2.3, S3.2 | feature | Submit without a slot / with a full slot | Rejected | ✅ |
| TN.3.6 | AC3.3.1 | feature | Open confirmation | Reference, items, location, address, time shown | ✅ |

### Security tests
| ID | Covers threat | Scenario | Expected | Status |
|---|---|---|---|---|
| TN.S3.1 | S3.1 | GET `/qr/http://evil.com` | No off-site redirect | ✅ |

## Sprint 4
| ID | Covers | Type | Scenario | Expected | Status |
|---|---|---|---|---|---|
| TN.4.1 | AC4.1.1 | feature | Order with items from two producers, run job | Two `notification_logs` rows `sent`; recipients are the producer emails | ✅ |
| TN.4.2 | AC4.1.2, S4.2 | feature | Place an order | Notification job queued (not inline); scoped to the order | ✅ |
| TN.4.3 | AC4.2.1, S4.1 | feature | Failing channel, run job | Log `failed` with error; admin alerted | ✅ |
| TN.4.4 | AC4.3.1 | feature | Admin resends | New notification queued and logged | ✅ |

## Sprint 5
| ID | Covers | Type | Scenario | Expected | Status |
|---|---|---|---|---|---|
| TN.5.1 | AC5.1.1 | feature | GET `/reorder/{slug}` | Curated landing shown; `click` event recorded | ✅ |
| TN.5.2 | AC5.1.2 | feature | Reorder from the page | `order` event links order to campaign | ✅ |
| TN.5.3 | AC5.1.3, S5.2 | feature | Generate campaign message | Contains `/reorder/{slug}` link | ✅ |
| TN.5.4 | AC5.2.1, S5.1 | feature | Opt out, then send | Opt-out excluded from sends | ✅ |
| TN.5.5 | AC5.2.2 | feature | `SendCampaign` | `sent` event per non-opt-out recipient | ✅ |

## Sprint 6
| ID | Covers | Type | Scenario | Expected | Status |
|---|---|---|---|---|---|
| TN.6.1 | AC6.1.1 | feature | Anonymize an order | name/phone = `[anonymized]`; `anonymized_at` set | ✅ |
| TN.6.2 | AC6.1.2 | feature | Export an anonymized order | `customer_name`/`customer_phone` columns = `[anonymized]` | ✅ |
| TN.6.3 | AC6.1.3 | feature | Place an order | `consent_given` true, `consent_version` `v1`, `consent_at` set | ✅ |
| TN.6.4 | AC6.2.1 | feature | GET `/admin` as admin | Dashboard shows the five counts | ✅ |
| TN.6.5 | AC6.3.1 | unit | Check go-live docs | `docs/Go_live_checklist.md` + `docs/Operations.md` exist | ✅ |
| TN.6.6 | AC6.3.2 | unit | Check changelog | `CHANGELOG.md` contains `v1.0.0` | ✅ |

### Security tests
| ID | Covers threat | Scenario | Expected | Status |
|---|---|---|---|---|
| TN.S6.1 | S6.1 | Export an anonymized order | No real names/phones in the export columns | ✅ |
| TN.S6.2 | S6.2 | Inspect the `orders` schema | No card data columns exist | ✅ |

## Sprint 7
| ID | Covers | Type | Scenario | Expected | Status |
|---|---|---|---|---|---|
| TN.7.1 | AC7.1.1 | feature | Checkout with `payment_method=card` | Order card/awaiting + `payment_reference`; redirect to gateway | ✅ |
| TN.7.2 | AC7.1.2 | feature | Signed `checkout.session.completed` webhook | Order `payment_status` = `paid` | ✅ |
| TN.7.3 | AC7.1.3 | feature | Checkout with default method | Order `pickup`/`unpaid` | ✅ |
| TN.7.4 | AC7.2.1, S7.1 | feature | Webhook with invalid signature | 400; order unchanged | ✅ |
| TN.7.5 | AC7.2.2, S7.2 | unit | Inspect the `orders` schema | No card data columns exist | ✅ |
| TN.7.6 | AC7.3.1 | feature | Confirmation for a paid order | Payment status shown | ✅ |

## Sprint 8
| ID | Covers | Type | Scenario | Expected | Status |
|---|---|---|---|---|---|
| TN.8.1 | AC8.1.1 | unit | Check partnership proof | `docs/partnership-proof/` non-empty; seed sets `partnership_proof_path` | ✅ |
| TN.8.2 | AC8.1.2 | unit | Check evidence export | CSV has `[anonymized]` name/phone only | ✅ |
| TN.8.3 | AC8.1.3 | unit | Check execution record + demo | `docs/Test_execution.md` maps T-01–T-15; `docs/Demo_script.md` exists | ✅ |