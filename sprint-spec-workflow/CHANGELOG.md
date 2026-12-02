# Changelog

## 1.3.0 (2026-11-26)
- `check_docs.sh` fails on a non-functional target in `Architecture.md` that is neither proved by an existing criterion nor watched in `Operations.md`. There are 2 new test cases (18 in total), and the fixture now has an `Architecture.md`.
- Feature flags for risky changes: staff first, then a small share of users, then everyone. Turning the flag off is the first rollback.
- Safe migrations: expand → migrate → contract, tested on production-sized data, with a written way to undo each one.
- Disaster recovery targets (RPO and RTO) are now required in `Architecture.md`. Restore drills are timed against them, and a drill that misses them is a High issue.

## 1.2.0 (2026-11-26)
The skill now covers the whole lifecycle, not just the MVP build:
- Design: new `Architecture.md`, covering components, data model, API contracts, integrations, and non-functional targets that acceptance criteria must prove.
- Release:
  - new `Go_live_checklist.md`, covering environments, CI/CD, and the release and rollback steps;
  - after go-live, each release gets a semver version and release notes users can read.
- Operations:
  - new `Operations.md`, covering monitoring and alerts, the runbook, the maintenance schedule, and incidents and postmortems;
  - new Phase 5: Operate and iterate, covering incidents, maintenance, planning from feedback and metrics, retiring features, and end-user docs.
- Privacy and compliance controls in the security template.
- Sprint size (S/M/L) compared with the sessions it took, so forecasts come from real numbers.

## 1.1.0 (2026-11-25)
- `check_docs.sh`:
  - fails when the docs or the tests folder are missing, or when it finds no criteria (it used to print "docs OK");
  - reads criteria that are indented or bold;
  - reads `**High**` and `high`;
  - checks that High audit findings have a security test;
  - skips the tests and file paths of sprints that haven't started (⬜ or ⏭️);
  - handles paths with spaces and CRLF files;
  - no longer uses `\b`, which isn't portable.
- Added `tests/run.sh`, with 16 cases and an example fixture.
- SKILL.md:
  - "Where am I?" now has a row for repos that aren't in git, and a review-only `docs/` counts as no docs;
  - new rules for a failed sprint and for hotfixes;
  - pages fetched from competitor sites are treated as untrusted;
  - automated accessibility check in the visual check;
  - model and cost in the handoff Metrics line.
- templates.md: supply-chain and AI/LLM security controls, an AI abuse case, a rule for issue IDs when sessions run in parallel, and an `AGENTS.md` template.
- Added README, CHANGELOG and `install.sh`.

## 1.0.0
- First version: SKILL.md, templates.md, reviews.md and check_docs.sh.
