# Test Execution Record

Maps the SRS test plan (§8, T-01–T-15) to the automated tests in this repository
and the manual steps the team must run. Automated tests are executed with
`php artisan test`; manual/real-user steps are performed during the pilot and
evidenced with photos and the anonymized export.

| ID | Scenario | Automated coverage | Manual / real-user step | Status |
|---|---|---|---|---|
| T-01 | Browse catalog on mobile (360px) | `CatalogTest::test_a_c1_2_2_catalog_is_mobile_friendly` | Open `/catalog` at 360px, screenshot | ✅ auto |
| T-02 | Arabic locale / RTL | `CatalogTest::test_a_c1_3_1_arabic_locale_is_rtl` | Switch to AR, screenshot | ✅ auto |
| T-03 | Add to basket, totals | `CheckoutTest::test_a_c2_1_2_basket_total` | Add 2 products, verify total | ✅ auto |
| T-04 | Consent enforcement | `CheckoutTest::test_a_c2_2_1_consent_required` | Uncheck consent, submit | ✅ auto |
| T-05 | Invalid phone | `CheckoutTest::test_a_c2_2_2_phone_validation` | Enter `12345`, then valid | ✅ auto |
| T-06 | Successful order | `CheckoutTest::test_a_c2_3_1_order_created` | Complete checkout | ✅ auto |
| T-07 | Duplicate guard | `CheckoutTest::test_a_c2_3_2_idempotency` | Double-click submit | ✅ auto |
| T-08 | Producer notification | `NotificationTest::test_a_c4_1_1_logs_per_producer` | Producer confirms receipt | ✅ auto |
| T-09 | Notification failure path | `NotificationTest::test_a_c4_2_1_failure_alerts_admin` | Disable gateway, resend | ✅ auto |
| T-10 | Slot capacity | `PickupQrTest::test_a_c3_2_2_full_slot_not_selectable` | Fill a slot | ✅ auto |
| T-11 | Admin fulfilment + audit | `OrderResource` audit (Sprint 0) | Set order fulfilled | ⬜ manual |
| T-12 | Anonymized export | `PrivacyEvidenceTest::test_a_c6_1_2_export_anonymized_order` | Export CSV, commit | ✅ auto |
| T-13 | Reorder campaign | `ReorderTest::test_a_c5_1_1_reorder_landing_records_click` | Send, click, order | ✅ auto |
| T-14 | Opt-out | `ReorderTest::test_a_c5_2_1_opt_out_excludes` | Opt out, resend | ✅ auto |
| T-15 | Real-user pilot (2 customers) | — | 2 real customers order + collect, photos | ⬜ team |

**Milestone 3 pass condition:** T-01–T-08 and T-15 pass. T-15 and the photos are
captured by the team during the pilot; this repo proves T-01–T-14 automatically.

**Evidence committed:** `docs/evidence/anonymized-orders.csv` (anonymized export).