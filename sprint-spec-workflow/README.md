# Sprint Spec Workflow

A Claude Code skill for building an app in spec-driven sprints. A set of living docs in a project's `docs/` folder (plan, security, tests, UI rules, decisions, handoffs, QA issues) carries the context between sessions and between models. That lets a strong model plan and review while a cheaper one executes.

## Layout

| Path | What |
|---|---|
| `src/sprint-spec-workflow/SKILL.md` | The workflow. Start with its "Where am I?" table. |
| `src/sprint-spec-workflow/templates.md` | Templates for every doc in `docs/`, the executor prompt, and an `AGENTS.md` template for projects. |
| `src/sprint-spec-workflow/reviews.md` | Review modes: scorecard, bug hunt, code review, security audit, testability review. |
| `src/sprint-spec-workflow/check_docs.sh` | Checks that a project's `docs/` agree with each other and with its tests and files. It exits 1 on any problem, so CI can run it. |
| `tests/fixtures/good/` | A small worked example of a project's `docs/`. It is also the test fixture. |
| `tests/run.sh` | Self-test for `check_docs.sh`. |

## Install

```bash
bash install.sh   # copies src/sprint-spec-workflow to ~/.claude/skills/sprint-spec-workflow, replacing the old copy
```

Re-run it after every change so the installed copy never drifts from the source. For tools that don't load skills, copy the `AGENTS.md` template from `templates.md` into the project root.

## Test

```bash
bash tests/run.sh
```

It needs bash and GNU or BSD grep, sed and awk. On Windows, use Git Bash or WSL.

## Version

The version is in the `SKILL.md` frontmatter (`metadata.version`). Changes are listed in [CHANGELOG.md](CHANGELOG.md).
