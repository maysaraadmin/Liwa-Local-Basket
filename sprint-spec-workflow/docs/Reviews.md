# Reviews

## Scorecard (2026-11-25, not a git repo, so no commit)

Subject: the skill package in `src/sprint-spec-workflow/` (SKILL.md 209 lines, templates.md 224, reviews.md 151, check_docs.sh 29). Factors are read for a skill, not an app: "UI/UX" means how easy it is for an agent and a human to use, and "performance" means context cost.

| Factor | Score | Why (evidence) | To raise it |
|---|---|---|---|
| Agent/user ergonomics ("UI/UX") | 7 | The "Where am I?" table (`SKILL.md:17-27`) sends the agent to the right phase, and the templates are concrete. But there's no path for a review in a repo with no `docs/`: a scorecard has to create `docs/Reviews.md`, and then the next session hits the "docs/ exists" row and looks for a `Handoff.md` that isn't there. The sync row (`SKILL.md:21`) depends on git, but non-git repos are only handled in Phase 3 (`SKILL.md:128`). | Add a row for "review only, no plan yet". Move the non-git check to the top of the table. |
| Context cost ("performance") | 7 | About 600 lines in total, and AGENTS.md makes the agent read all three files before most work. reviews.md is loaded in full even when only one of its five modes is needed. | Split reviews.md into one file per mode, or put a mode index at the top. Keep SKILL.md under about 150 lines. |
| Feature coverage | 8 | Covers intake, onboarding an existing project, planning, execution, QA, five review modes, the planner/executor split, a mid-sprint stop (`SKILL.md:148`), and manual acceptance criteria. Missing: rollback when a sprint fails, hotfixes outside a sprint, and two executors working in parallel (Issue IDs `I-001` will collide). | Add a short section on hotfixes and rollback, and a way to allocate IDs. |
| Security of the guidance | 7 | The abuse cases are strong (`templates.md:73-80`), and go-live needs a clean audit (`SKILL.md:95`). Missing: supply chain (lockfiles, pinned CI actions, secret scanning in CI), threats for LLM or AI features, and prompt injection from competitor sites fetched in Phase 1. Audit rows marked High are never checked by tooling (see the next row). | Add these to the global controls, and tell the agent to treat fetched competitor pages as untrusted data. |
| Code quality (`check_docs.sh`) | 4 | Bugs confirmed with fixtures (details below): it passes when `docs/` is missing, drops criteria that are indented or bold, ignores `**High**` and `high`, and fails on file paths that a not-yet-built sprint names. | Fix the 5 bugs below. About 15 lines in total. |
| Maintainability | 4 | No git, no version, no changelog. The installed copy in `~/.claude/skills/sprint-spec-workflow/` is out of date: it has no `check_docs.sh`, and its template uses `AC N.1.1` with a space, which breaks the mapping check. Nothing keeps the source and the installed copy in step. | `git init`, add a version in the frontmatter, and install with a symlink or a copy script instead of copying by hand. |
| Tests | 2 | There are none. `check_docs.sh` gates CI for every project that uses the skill, and no test covers it. | Add `tests/fixtures/{good,bad}/docs` plus a runner that checks the exit code and output. Add evals (`claude plugin eval`) for when the skill triggers and for each phase it picks. |
| Documentation for humans | 4 | No README, no install steps, no example `docs/`, no license. AGENTS.md points at `src/...`, a path that only exists in this repo. A project that adopts the skill has to write its own AGENTS.md. | Add a README, an AGENTS.md template inside the skill folder, and a small worked example project. |
| Portability | 5 | The script is bash only. It uses `\b` in `grep -E`, which works in GNU grep (unconfirmed on BSD/macOS). On Windows it needs Git Bash or WSL. `for f in $(...)` breaks on paths that contain spaces. | Test it on macOS, or rewrite it in Python (stdlib only) if the users' projects are mostly Python. |
| Accessibility and i18n guidance | 6 / 7 | RTL and i18n are well planned (`SKILL.md:106`). Accessibility is one line in the UI template, and there's no automated check in Phase 3 step 6. | Add an axe or Lighthouse run to the visual check, with zero serious violations as the bar. |

**Overall:** 5.5/10. The method is good (about 8). The tooling, tests and distribution around it pull the score down.

**Biggest gaps:** `check_docs.sh` passes silently when the docs aren't there; it has no tests; the installed copy has drifted from the source.

**Not considered yet:**
- Check test *results* (JUnit XML), not just test names: a skipped or failing `test_AC1_1_1` currently counts as covered.
- A `--sprint N` or "only ✅ sprints" mode for the path check.
- Model and token cost per sprint in the Metrics line, so the planner/executor split can be measured.
- A golden example `docs/` that doubles as the fixture for the script's tests.

**Change since last scorecard:** first scorecard.

**Fixes applied (2026-11-25, version 1.1.0):**
- Fixed all 5 `check_docs.sh` bugs, plus paths with spaces, CRLF files and the non-portable `\b`.
- Also fixed one bug found while fixing: planned sprints' criteria failed "no test" from the moment the plan was written.
- Added `tests/run.sh` (16 cases, all pass), README, CHANGELOG, `install.sh`, and a version in the frontmatter. The installed copy is in step with the source again.
- Added the guidance gaps to SKILL.md and templates.md (see CHANGELOG).
- Not done:
  - LICENSE (the owner's choice);
  - splitting reviews.md;
  - checking test results (JUnit) instead of test names;
  - evals with `claude plugin eval`;
  - a macOS run.

### check_docs.sh bugs (reproduced with fixtures)
| # | Issue | Where | Severity | Fix |
|---|---|---|---|---|
| 1 | With no `docs/` it prints grep errors, then "docs OK" and exits 0. A CI gate passes on an empty repo. | `check_docs.sh:8` | High | `[ -f docs/Implementation.md ] \|\| { echo "no docs/Implementation.md"; exit 1; }` for each required file. Also fail when the criteria count is 0. |
| 2 | Criteria written as `  - AC1.1.2` (indented) or `- **AC1.1.3**` are skipped silently. The fixture had 5 criteria and the script counted 3. | `check_docs.sh:8` | Medium | Use `^\s*- \**AC[0-9.]+[0-9]`, or document the strict format in templates.md. |
| 3 | A threat marked `**High**` or `high` is never checked. | `check_docs.sh:19` | Medium | `grep -iE` and allow `\**` around High. |
| 4 | High findings in the `## Audit` table are never checked: the severity is in column 3, but the regex expects it in column 4. | `check_docs.sh:19` | Medium | Add a second pass over Audit rows that requires an Open status or a linked test. |
| 5 | A file path named in a sprint that isn't built yet is reported as `missing`, so CI goes red as soon as the plan is written. | `check_docs.sh:23-26` | Medium | Check paths only in ✅ sprints and in Handoff.md, or add a `planned:` marker. |
