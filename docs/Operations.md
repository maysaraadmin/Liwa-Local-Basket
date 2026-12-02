# Operations Runbook: Liwa Local Basket

Self-hosted Laravel 13 + Filament 3 + SQLite/PostgreSQL. This runbook is the
"watched" proof for the NFRs in `docs/Architecture.md` (NFR-1..NFR-6).

## 1. Backup (NFR-5, RPO ≤ 24h)
- Schedule a daily DB dump (SQLite: copy the file; PostgreSQL: `pg_dump`).
- Store dumps off the server (object storage or a second host), encrypted.
- Retention: keep at least 7 daily dumps.
- Verify a dump by restoring it into a scratch DB at least weekly.

## 2. Restore (NFR-6, RTO ≤ 4h)
1. Provision a clean host with the same PHP/Node versions.
2. `composer install` + `npm install` + `npm run build`.
3. Restore the latest dump into the DB.
4. `php artisan migrate` (no pending migrations expected).
5. `php artisan config:cache` + `php artisan queue:restart`.
6. Smoke test: `/`, `/catalog`, `/admin` login, place a test order.

## 3. Monitoring (NFR-1, NFR-2, NFR-4)
- Uptime monitor on `/` (1-minute interval), alert on 2 consecutive failures.
- App log (`storage/logs/laravel.log`) captures order events and notification failures.
- Watch the dashboard "Failed notifications" stat; resend from the order record.
- TTFB / order-submission timing sampled from the app log; investigate if p95 > 1s / 2s.

## 4. Incidents
- **Notification failure spike:** open the order, "Resend notification"; if the channel is
  down, switch `NOTIFICATION_CHANNEL` to a working one and retry.
- **Data concern / erasure request:** use the admin "Anonymize" action on the order (FR-44).
- **Suspected breach:** follow the privacy note; export only anonymized evidence (FR-45).

## 5. Release
- Tag releases (`v1.0.0`), keep a changelog (`CHANGELOG.md`).
- Before each release: `composer audit`, `php artisan test`, `./vendor/bin/pint`.