# Review modes

Five ways to review the project, for when the user asks for one ("score this project", "find bugs", "code review", "security audit", "testability review") or when the planner reviews a sprint. Each one reads the real code, not the docs' description of it.

Rules for every mode:
- Be critical and specific. Every finding names a file and line (`path:line`), says what goes wrong in a concrete case, and gives a fix. Leave out generic advice ("add more tests", "follow best practices") unless you tie it to a specific place.
- Base the feedback on the project's own language, framework and conventions (read `Decisions.md` first). Don't report a logged decision as a flaw. If one looks wrong, say so as a proposal to supersede it.
- Verify before reporting. Read the surrounding code, run the test, or reproduce the problem. Drop anything you can't confirm, or mark it *unconfirmed*.
- Rank by real-world impact and exploitability, not by how many findings there are.
- Use the severity scale from `Issues.md`: **High** (blocks a main flow, loses data, or a security hole), **Medium** (wrong behaviour with a workaround), **Low** (cosmetic, wording, minor).
- **Write the results into the docs**, then summarise in chat:
  - bugs and UX problems go to `Issues.md`;
  - security findings go to `Security_issues.md` under `## Audit (date)`;
  - structural proposals go to `Decisions.md` as *Proposed*;
  - the scorecard and each review's summary go to `docs/Reviews.md`, newest at the top.
- Don't fix anything in the same pass unless the user asked for that. Propose which sprint takes the fixes.

---

## 1. Scorecard (0–10)

**Use when:** "score the project", "how good is it", or before go-live. Repeat it after a few sprints to show the trend.

**Factors** (add any that matter for this product):
- UI/UX
- accessibility
- i18n/RTL, where it applies
- performance
- features against the MVP
- security
- code quality
- maintainability
- testability and tests
- operations: deploy, backups, monitoring
- documentation

**Rules:**
- 10 means nothing meaningful is left to improve. Most real projects sit between 5 and 8.
- Explain every score with evidence from the code.
- Say what is missing, and suggest improvements the user may not have considered.

**Format** (in `docs/Reviews.md`):
```markdown
## Scorecard (YYYY-MM-DD, at commit <hash>)
| Factor | Score | Why (evidence) | To raise it |
|---|---|---|---|
| Security | 7 | … `path:line` … | … |
**Overall:** x/10. **Biggest gaps:** … **Not considered yet:** …
**Change since last scorecard:** …
```

---

## 2. Bug hunt

**Use when:** "find bugs", or before closing a sprint that touched risky logic.

**Look for:**
- logic errors;
- runtime failures, such as None or empty input, off-by-one errors, time zones and dates, and unhandled exceptions;
- races and double-submits;
- wrong error handling;
- state that can go out of step;
- performance traps, such as N+1 queries, unbounded loops and loading everything into memory;
- security slips on the way.

**Rules:** each finding needs a reproduction (inputs → wrong result) and a fix. Prefer writing the failing test that proves it.

**Format:** one `Issues.md` row per bug (Type: Bug or Perf). In chat, a short list ranked by severity.

---

## 3. Senior code review

**Use when:** "review the code", or when the planner reviews a sprint's diff (the `### Review` notes in `Handoff.md`).

**Scope:**
- readability and maintainability;
- code smells and anti-patterns;
- duplication that should be shared;
- performance and efficiency;
- adherence to the project's conventions and the framework's best practices;
- whether the diff meets the sprint's acceptance criteria.

**Format:**
```markdown
### Review (YYYY-MM-DD)
| # | Issue | Where | Risk (High/Medium/Low) | Suggested improvement and why |
|---|---|---|---|---|
**ACs checked against the diff:** x/y. **Verdict:** accept / accept with follow-ups / rework.
```

---

## 4. Security and performance audit

**Use when:** "security audit", when the MVP is done, before go-live, or after a sprint that touched money, roles, files, exports or personal data.

**Scope:**
- injection and unsafe patterns;
- authentication and sessions;
- authorization on every route (IDOR and role checks);
- file handling;
- secrets and personal data in responses and logs;
- dependency risks;
- performance bottlenecks;
- edge cases that cause failures or instability under load or with bad input.

**Rules:**
- Prioritise exploitability and impact.
- Label every finding's severity.
- Give a concrete mitigation, not "sanitise input".
- Run the available automated security tools or skills first.
- Then check the business-logic abuse cases (the list in the `Security_issues.md` template) by hand against the code: prices and totals worked out on the server, an ownership check on every resource route, role checks, races on money, coupons and stock, file uploads, bulk export, PII in responses and logs.

**Format** (in `Security_issues.md`):
```markdown
## Audit (YYYY-MM-DD)
| ID | Identified issue | Severity | Explanation (how it is exploited, impact) | Recommended fix or mitigation | Status |
|---|---|---|---|---|---|
```

---

## 5. Testability and maintainability review

**Use when:** "testability review", when tests are slow or flaky, or before a large new feature area.

**Scope:**
- unit and integration testability;
- hidden dependencies, such as the real clock, the network, global state and settings read at import time;
- coupling between modules;
- code paths no test reaches (the JS layer, management commands, error branches);
- risks to future features: where the next likely change will hurt.

**Rules:**
- Point at the design decisions that make testing hard.
- Suggest structural changes with the reasoning behind them, such as single seams for time and I/O, or splitting a module.
- Keep it practical: each suggestion should be doable within one sprint.

**Format** (in `docs/Reviews.md`):
```markdown
## Testability review (YYYY-MM-DD)
### Testability assessment
…
### Long-term design risks
…
### Improvement recommendations
| # | Change | Why | Effort (S/M/L) | Sprint |
|---|---|---|---|---|
```
