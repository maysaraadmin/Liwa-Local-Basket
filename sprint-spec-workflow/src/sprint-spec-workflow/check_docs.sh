#!/usr/bin/env bash
# Check that docs/ agree with each other and with the code. Run from the repo root.
# Usage: bash check_docs.sh [tests-dir]   (default: tests). Exits 1 if anything is off, so CI can run it.
# Sprints marked ⬜ or ⏭️ in the Sprint Status table are planned: their criteria still need a row in
# Test_scenarios.md, but not a test yet, and the files they name don't have to exist yet.
TESTS=${1:-tests}
fail=0
say() { echo "$1"; fail=1; }
end='([^0-9]|$)'  # end of an ID, so AC1.1.1 doesn't match AC1.1.10 (no \b: not portable)

for f in docs/Implementation.md docs/Test_scenarios.md docs/Security_issues.md "$TESTS"; do
  [ -e "$f" ] || { echo "missing: $f"; exit 1; }
done

todo=" $(awk -F'|' '/⬜|⏭/ && $2 ~ /^ *[0-9.]+ *$/ { gsub(/ /, "", $2); printf "%s ", $2 }' docs/Implementation.md)"
# print the docs without the sections of planned sprints
live() { awk -v todo="$todo" '{ sub(/\r$/, "") } FNR == 1 || /^## / { on = 1 }
  /^## Sprint [0-9.]+([: ]|$)/ { split($0, w, " "); n = w[3]; sub(/:$/, "", n); on = !index(todo, " " n " ") } on' "$@"; }
# criteria may be indented or bold: "- AC1.1.1:" or "  - **AC1.1.1**:"
acs() { grep -oE '^[[:space:]]*- \**AC[0-9.]+[0-9]' | grep -oE 'AC[0-9.]+[0-9]' | sort -u; }

all=$(acs < docs/Implementation.md)
n=$(echo "$all" | grep -c .)
echo "features: $(grep -cE '^### F[0-9]' docs/Implementation.md) · criteria: $n"
[ "$n" -gt 0 ] || say "no acceptance criteria in docs/Implementation.md"

for a in $all; do grep -qwF "$a" docs/Test_scenarios.md || say "unmapped: $a"; done
# test_AC1_1_1_... in a test name, or AC1.1.1 in a docstring
for a in $(live docs/Implementation.md | acs); do
  grep -rqE "(${a//./_}|${a//./\\.})$end" "$TESTS" || say "no test: $a"
done

# every High threat (| S3.1 | threat | area | High |) and every High audit finding has a security test
threats=$(grep -E '^\| *S[0-9]+\.[0-9]+ *\|([^|]*\|){2} *\**[Hh][Ii][Gg][Hh]\** *\|' docs/Security_issues.md |
  sed -E 's/^\| *(S[0-9]+\.[0-9]+).*/\1/')
audit=$(awk -F'|' '{ sub(/\r$/, "") } /^## / { on = /^## Audit/ }
  on && NF > 4 { id = $2; s = tolower($4); gsub(/[ *]/, "", id); gsub(/[ *]/, "", s); if (s == "high") print id }' docs/Security_issues.md)
for s in $threats $audit; do
  grep -qwF "$s" docs/Test_scenarios.md || say "High finding with no security test: $s"
done

# every non-functional target (| NFR-1 | target | measured by | proved in |) is proved by an existing
# criterion, or watched in Operations.md
if [ -f docs/Architecture.md ]; then
  while IFS='|' read -r _ id _ _ proved _; do
    ac=$(grep -oE 'AC[0-9.]+[0-9]' <<<"$proved" | head -1)
    if [ -n "$ac" ]; then grep -qxF "$ac" <<<"$all" || say "NFR proved by a criterion that doesn't exist: ${id// /} ($ac)"
    else grep -qF 'Operations.md' <<<"$proved" || say "NFR with no criterion: ${id// /}"; fi
  done < <(grep -E '^\| *NFR-[0-9]+ *\|' docs/Architecture.md | tr -d '\r')
fi

# every file path the docs name (in backticks, from the repo root) exists
missing=$(live docs/*.md | grep -oE '`[A-Za-z0-9_.-]+/[A-Za-z0-9_./ -]+\.[A-Za-z0-9]+`' | tr -d '`' | sort -u |
  while IFS= read -r f; do [ -e "$f" ] || echo "missing: $f"; done)
[ -z "$missing" ] || say "$missing"

[ $fail = 0 ] && echo "docs OK"
exit $fail
