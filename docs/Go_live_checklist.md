# Go-live Checklist: Liwa Local Basket

Pilot window: 11–19 Dec. Complete every box before the window opens.

## Pre-flight (code & config)
- [ ] `composer install` + `npm install` + `npm run build` on the target host
- [ ] `.env` set for production: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://…`
- [ ] `php artisan key:generate` run once; key stored outside the repo
- [ ] `php artisan migrate --seed` (or `migrate` on an existing DB) succeeds
- [ ] `php artisan test` green; `./vendor/bin/pint` clean
- [ ] `composer audit` reports no known advisories
- [ ] HTTPS enforced; `SESSION_SECURE_COOKIE=true`; HSTS/CSP headers present
- [ ] Queue worker running (`php artisan queue:work`) and monitored
- [ ] Scheduler running (`php artisan schedule:run` every minute) if used

## Data & privacy
- [ ] Only the anonymized CSV export is committed to the public repository (FR-45)
- [ ] No payment card data anywhere (FR-46)
- [ ] Consent status + version + timestamp stored per order (FR-43)
- [ ] Backup of the production DB taken and a restore drill completed (see `docs/Operations.md`)

## Pilot window (11–19 Dec)
- [ ] Dashboard reviewed daily: orders today, pending, total AED, active producers, failed notifications
- [ ] Failed producer notifications retried/resended from the order record
- [ ] Daily DB backup verified
- [ ] Uptime monitor active (target 99%)

## Rollback
- [ ] Previous release artefact kept for instant rollback
- [ ] DB restore procedure documented in `docs/Operations.md`
- [ ] Rollback decision owner named for the pilot

## After the window
- [ ] Export anonymized evidence, commit, tag the release
- [ ] Review metrics vs. SRS success criteria
- [ ] File follow-ups for deferred items (FR-15, FR-42, WhatsApp/Telegram channels)