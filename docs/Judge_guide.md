# 🏆 For Hackathon Judges (Tatweer) — Quick Evaluation

| What You Need | Location | Time to Review |
|---------------|----------|----------------|
| **Problem & Solution** | `docs/problem-statement.md` | 2 min |
| **Requirements (SRS)** | `docs/SRS.md` | 5 min |
| **Live Demo Script (≤3 min)** | `docs/Demo_script.md` | 3 min |
| **Test Execution Record (T-01–T-15)** | `docs/Test_execution.md` | 3 min |
| **Anonymized Evidence Export** | `docs/evidence/anonymized-orders.csv` | 1 min |
| **Partnership Proofs (2 producers)** | `docs/partnership-proof/` | 2 min |
| **Security Threat Models** | `docs/Security_issues.md` | 5 min |
| **Architecture & Decisions** | `docs/Architecture.md`, `docs/Decisions.md` | 5 min |
| **Operations & Go-Live** | `docs/Operations.md`, `docs/Go_live_checklist.md` | 3 min |

## 🎯 Scoring Highlights

| Category | Evidence | Score Impact |
|----------|----------|--------------|
| **Problem Understanding** | Clear problem statement, user journeys, SRS with 50+ FRs/NFRs | ✅ |
| **Technical Excellence** | Laravel 13, PHP 8.3, Filament 3, Tailwind v4, zero card data (PCI DSS), CSP/HSTS | ✅ |
| **Privacy & Compliance** | Consent versioning, anonymization, opt-out, phone hashing, no PII in exports | ✅ |
| **Testing Rigor** | 56 tests (unit + feature), security tests (S2.x, S7.x), AC-traceable | ✅ |
| **Code Quality** | PHPStan level 5, Pint, architecture (Actions, Contracts, Services, State Machine) | ✅ |
| **DevOps Maturity** | GitLab CI, Woodpecker CI, Renovate, Makefile, structured logging, health checks | ✅ |
| **Innovation** | QR→catalog source tracking, feature flags (Pennant), reorder campaigns with analytics | ✅ |
| **Documentation** | 15+ markdown docs, sprint-by-sprint log, threat models, runbooks | ✅ |
| **Open Source** | All CI/CD with open tools (no vendor lock-in), MIT license | ✅ |
| **Arabic/RTL Support** | Full i18n, RTL layout, locale switching, localized notifications | ✅ |

## ⚡ Quick Start for Judges

```sh
# One-command setup (requires Docker)
docker run --rm -v $(pwd):/app -w /app php:8.3-cli-alpine sh -c "
  apk add --no-cache git unzip libzip-dev libpng-dev icu-dev oniguruma-dev postgresql-dev nodejs npm
  docker-php-ext-install -j$(nproc) pdo pdo_mysql pdo_pgsql zip intl opcache bcmath
  curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
  composer install --no-interaction
  cp .env.example .env
  php artisan key:generate
  php artisan migrate --seed --force
  npm ci && npm run build
  php artisan serve --host=0.0.0.0 --port=8000
"
# Visit: http://localhost:8000
# Admin: http://localhost:8000/admin (admin@liwalocalbasket.ae / password)
```

> **Note:** Stripe test keys are pre-configured in `.env` for card payment demo. Webhook requires ngrok for live testing.

## 📋 Judge Checklist (Copy-Paste)

- [ ] Problem statement aligns with Al Dhafra producer needs
- [ ] SRS covers all functional/non-functional requirements
- [ ] Demo script shows complete user flow (QR → catalog → basket → checkout → confirmation)
- [ ] Tests pass: `php artisan test` (56/56)
- [ ] Security: No card data stored, CSP/HSTS, consent versioning, anonymization works
- [ ] Privacy: Opt-out functional, exports anonymized, phone hashing in campaigns
- [ ] Arabic/RTL: Switch language, verify layout flips
- [ ] Admin: Dashboard stats, order actions (status/audit/anonymize/export), partnership proofs
- [ ] Reorder: Campaign landing, click/order tracking, opt-out
- [ ] Code quality: `./vendor/bin/pint --test && ./vendor/bin/phpstan analyse`
- [ ] CI/CD: Open source configs (GitLab, Woodpecker, Renovate)
- [ ] Documentation: 15+ files, traceable from SRS → Implementation → Tests