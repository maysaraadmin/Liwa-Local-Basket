#!/usr/bin/env bash
# Install (or update) the skill into ~/.claude/skills, replacing the old copy so removed files don't linger.
# Usage: bash install.sh
set -e
src="$(cd "$(dirname "$0")" && pwd)/src/sprint-spec-workflow"
dst="$HOME/.claude/skills/sprint-spec-workflow"
[ -f "$src/SKILL.md" ] || { echo "not found: $src/SKILL.md"; exit 1; }
rm -rf "$dst"
mkdir -p "$(dirname "$dst")"
cp -r "$src" "$dst"
echo "installed $(grep -m1 'version:' "$dst/SKILL.md" | tr -d ' ') to $dst"
