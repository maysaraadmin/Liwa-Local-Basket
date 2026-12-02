# Templates for docs/

Copy these when creating the docs. Keep the headings: executors and reviewers look for them.
Status symbols: ⬜ not started · 🟡 in progress · ✅ done · ⚠️ done with gaps · ❌ failed or blocked · ⏭️ deferred

---

## Implementation.md

```markdown
# Implementation Plan: <Project>

## Overview
One paragraph: what it is, who it's for, the main flow.

## Stack
Frontend · Backend · Database · Auth · Hosting · Payments · Email · CI (see D-001)

## How to run
- Install: `...`
- Run: `...`
- Tests / lint / typecheck / audit: `...`

## Sprint Status
| Sprint | Goal | Size (S/M/L) | Sessions used | Status | Handoff |
|---|---|---|---|---|---|
| 1 | Foundations & auth | M | | ⬜ | |

---

## Sprint 1: <Goal>
**Definition of done:** the demo that must work at the end of this sprint.

### F1.1 <Feature name>
- [ ] Task
- [ ] Task

**Acceptance criteria**
- AC1.1.1: Given …, when …, then …
- AC1.1.2: …

### Progress notes
(the executor adds dated notes here)
```

For an existing project (Phase 0), start with `## Sprint 0.1: <area> (existing)` sections, all ✅.

---

## Security_issues.md

```markdown
# Security: <Project>

## Global controls (every sprint)
- Secrets only in environment variables; never in the client bundle, logs or git
- Server-side validation of every input; output escaping
- Authorization on every resource access (ownership and role, not just "logged in")
- Rate limits and lockout on login, password reset and write endpoints
- Sessions: secure cookies, timeout, CSRF protection; 2FA for admin roles
- Security headers (CSP, HSTS, frame-ancestors), CORS allowlist, HTTPS only
- File uploads: type checked by content, size limit, stored outside the web root, served with a safe content type
- Audit log of logins, permission changes, exports and deletions
- Backups: automated, verified by restoring, stored off the server
- Dependency audit before every handoff
- Supply chain: dependencies locked by a lockfile, CI actions pinned to a commit hash, secret scanning in CI
- AI/LLM features: model output is untrusted input; guard against prompt injection, data leaking into prompts, and runaway cost (per-user limits)

## Privacy and compliance
- Personal data inventory: what is stored, where, why, and who can see it
- Retention: how long each kind of data is kept, and the job that deletes it
- User rights: export my data, delete my account (including backups, on their next rotation)
- Consent: cookies and analytics only after consent where the law requires it; marketing opt-in
- Laws that apply (for example GDPR, Egypt's Personal Data Protection Law 151/2020), and a privacy policy that matches what the code does

## Sprint N
### Threats
| ID | Threat | Area | Severity | Control | Test | Status |
|---|---|---|---|---|---|---|
| SN.1 | … | … | High | … | TN.S1 | ⬜ |

### Business-logic abuse cases
- Can a user change a price, total, quantity or discount from the client?
- Can a user see or edit someone else's resource by changing an ID (IDOR)?
- Can an action be replayed or raced (double redeem, double refund, double submit)?
- Can one role do what only another may (a customer acting as a restaurant or admin)?
- Can someone upload a file that runs, or one that's too large?
- Can someone export or download data in bulk that they shouldn't?
- Is sensitive data (PII, location, payment details, internal IDs) exposed in responses or logs?
- Can text a user controls (a review, a file, a fetched page) steer an AI feature into leaking data or acting for them?

## Audit (YYYY-MM-DD)
| ID | Identified issue | Severity | Explanation (how it is exploited, impact) | Recommended fix or mitigation | Status |
|---|---|---|---|---|---|
```

The abuse-case review is required for any sprint that touches money, ownership, roles, files, exports or location.

---

## Test_scenarios.md

```markdown
# Test Scenarios: <Project>

## Sprint N
| ID | Covers | Type | Scenario | Expected | Status |
|---|---|---|---|---|---|
| TN.1 | ACN.1.1 | unit / integration / e2e | … | … | ⬜ |

### Security tests
| ID | Covers threat | Scenario | Expected | Status |
|---|---|---|---|---|
| TN.S1 | SN.1 | … | … | ⬜ |

### UI checks
- Loading, empty, error and success states render on every new screen
- Mobile (375px, by device emulation) and desktop (1280px+)
- Dark theme, if supported
- Right-to-left layout and complete translations, if Arabic is supported
```

Rules: every acceptance criterion has at least one test, and every High-severity threat has at least one security test. Put the ID in the test's name or docstring.

---

## UI_guidelines.md

```markdown
# UI Guidelines
## Tokens
Colours (with light and dark values), type scale, spacing scale, radius, shadows.
## Layout rules
Breakpoints, max widths, grid, right-to-left (logical properties: margin-inline, inset-inline).
## Components
Buttons, inputs, selects, tables, cards, modals, toasts, badges: their variants and states (hover, focus, disabled, loading).
## Required states for every screen
Loading (skeleton or progress), empty (with a next action), error (with retry), success feedback.
## Accessibility
Visible focus, labels on every input, contrast AA, keyboard reachable, no meaning by colour alone.
## Rules learned from QA
(added in Phase 4 when an issue type keeps coming back)
## References
Screenshots or links of the target look (original design, not a copy of a competitor's).
```

---

## Architecture.md

```markdown
# Architecture: <Project>

## Components
| Component | Job | Talks to | Code |
|---|---|---|---|
| Web app | … | API | `web/` (once it exists) |

A diagram (Mermaid) if more than three components.

## Data model
Each entity: its fields, its owner (which user or role), relations, and indexes for the main queries.

## API contracts
| Method | Path | Who may call | Request | Response | Errors |
|---|---|---|---|---|---|

## Integrations
Each external service: what for, the failure mode (what the app does when it's down), and the keys it needs.

## Non-functional targets
| ID | Target | Measured by | Proved in |
|---|---|---|---|
| NFR-1 | Main page loads in < 2 s on 4G | Lighthouse in CI | AC5.2.1 |
| NFR-2 | API p95 < 300 ms at 50 concurrent users | Load test (k6 or Locust) | AC6.3.1 |
| NFR-3 | 99.5% monthly uptime | Uptime monitor | Operations.md |
| NFR-4 | Lose at most 24 h of data (RPO) | Backup schedule, restore drill | Operations.md |
| NFR-5 | Back up within 4 h of losing the server (RTO) | Timed restore drill | AC6.4.1 |
```

Write a file path only once the file exists: `check_docs.sh` checks every path in this doc. It also fails on an NFR row whose last column names neither an existing criterion nor `Operations.md`.

---

## Go_live_checklist.md

```markdown
# Go-live checklist: <Project>

## Environments
| Env | URL | Deployed from | Data | Secrets in |
|---|---|---|---|---|
| Staging | … | main, on every merge | Fake or anonymised | … |
| Production | … | a version tag | Real | … |

## CI/CD pipeline
On every PR: lint · typecheck · tests · dependency audit · `check_docs.sh`. On merge: deploy to staging. On a tag: deploy to production after a manual approval.

## Release steps
| # | Step | Command | Expected | Done (date, name) |
|---|---|---|---|---|
| 1 | Back up the production database | `…` | Backup file listed | |
| 2 | Run migrations | `…` | No errors | |
| 3 | Deploy the tag | `…` | Health check returns 200 | |
| 4 | Smoke test the main flow | … | … | |

## Feature flags
| Flag | Guards | Stage (staff / n% / all) | Remove by |
|---|---|---|---|

## Migrations
| Migration | Kind (expand / backfill / contract) | Tested on production-sized data | Undo |
|---|---|---|---|

## Rollback
First turn off the feature flag, if there is one. Otherwise: exact commands to go back to the previous tag, and how to undo or keep a migration that ran. Rehearse it once on staging.

## Manual checks before launch
| ID | Check | How | Expected | Done (date, name) |
|---|---|---|---|---|
| T6.M1 | Restore drill | Restore last night's backup to a fresh server | App works on the restored data | |
| T6.M2 | Real email arrives | … | … | |
```

---

## Operations.md

```markdown
# Operations: <Project>

## Monitoring and alerts
| Signal | Tool | Alert when | Who gets it |
|---|---|---|---|
| Uptime | … | Down for 2 min | … |
| Error rate | … | > 1% of requests for 5 min | … |
| Disk, DB size, cost | … | > 80% of the limit | … |

## Runbook
For each alert: what it means, the first three things to check, and how to fix it or roll back.

## Maintenance schedule
| Task | Every | Last done (date, result) |
|---|---|---|
| Dependency updates and audit | month | |
| Restore drill from a real backup | quarter | |
| Alert and cost review | quarter | |
| Security audit | year | |

## Product metrics and feedback
| Metric or source | Target | Latest (date) |
|---|---|---|
| … | … | … |

## Incidents (newest at the top)
### INC-001 <what users saw> (YYYY-MM-DD)
**Impact:** who was affected, for how long. **Timeline:** detected · mitigated · fixed (times).
**Root cause:** … **Why it wasn't caught:** …
**Actions:** I-0xx (fix), I-0xx (test or alert that would have caught it).
```

---

## Decisions.md

```markdown
# Decisions
## D-001 Stack and hosting (YYYY-MM-DD)
**Decision:** …
**Why:** …
**Rejected alternatives:** …
**Status:** Active   (or: Superseded by D-0xx)
```

Executors don't reverse decisions. Only the planner supersedes one: add the new decision and mark the old one `Superseded by D-0xx`.

---

## Handoff.md (newest entry at the top)

```markdown
## Sprint N Handoff: <Goal> (YYYY-MM-DD)
**Status:** ✅ Done / ⚠️ Done with gaps / 🟡 Only manual checks left / ❌ Blocked
**Commit / PR:** <hash or link, or "not yet committed">

### Delivered
- F N.1 … (ACs passing: x/y)

### Not delivered / deferred
- … (why; moved to sprint M)

### Tests
Unit x/x · Integration x/x · E2E x/x · Security x/x

### Security
- Controls applied: …
- Open threats: …

### Deviations from plan
- …

### Known issues & tech debt
- …

### How to run / demo
Commands, test accounts, the URL to open.

### Next sprint should know
Gotchas, files to look at first, decisions to respect, decisions that look wrong.

### Metrics
ACs passed first run: x/y · User-reported issues since last sprint: n · Open security findings: n · Tests: n (counted, not estimated; dated by the entry) · Size planned: S/M/L, sessions used: n · Model and tokens/cost: … (if known)

### Review
(the planner's notes after reviewing the diff)
```

The entry must be enough on its own for a different model to continue with no other context.

---

## Issues.md

```markdown
# Issues
| ID | Sprint | Area | Type | Severity | Description | Steps to reproduce | Status |
|---|---|---|---|---|---|---|---|
| I-001 | 3 | Checkout | UI/UX · Bug · Security · Perf · i18n | High | … | 1. … 2. … | ⬜ Open |
```

Severity:
- **High:** blocks a main flow, loses or corrupts data, or is a security problem.
- **Medium:** wrong behaviour that has a workaround.
- **Low:** cosmetic, or wording.

Status: ⬜ Open · 🟡 In progress · ✅ Fixed (one-line note on the fix) · Won't fix (reason).

IDs: take the next free number. If several sessions log issues at the same time, put the sprint in the ID (`I-3-01`) so they don't collide.

---

## AGENTS.md (in the project root, for models that don't load skills)

```markdown
# Workflow

This project uses the sprint spec workflow in `<skill-folder>/SKILL.md` (for example `~/.claude/skills/sprint-spec-workflow/`).

- Read `SKILL.md` before any planning, sprint, QA or review work, and start with its "Where am I?" table.
- Read `templates.md` before creating or restructuring a doc, and `reviews.md` before any review (same folder).
- Project docs live in `docs/`. They are the source of truth between sessions and between models.
- Before a handoff, run `bash <skill-folder>/check_docs.sh <tests-dir>` and report its output.
- Skip any step that names a tool or skill you don't have, and say so in the handoff.
```

---

## Executor prompt (paste into the model that runs a sprint)

```text
You are the executor for Sprint N. Read AGENTS.md, then the workflow's SKILL.md, and do Phase 3 for Sprint N only.
- Start from the newest entry in docs/Handoff.md, then Sprint N in docs/Implementation.md, Security_issues.md and Test_scenarios.md.
- Follow the docs exactly. Don't change scope or reverse a decision in docs/Decisions.md; flag problems under "Next sprint should know".
- Put the AC or threat ID in every test's name or docstring.
- Before the handoff, run the commands in "How to run" and check_docs.sh, and report the real results.
- Stop after writing the handoff. Don't push or start the next sprint.
```
