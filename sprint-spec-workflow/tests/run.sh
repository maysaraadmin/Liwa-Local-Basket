#!/usr/bin/env bash
# Self-test for check_docs.sh: each case edits a copy of tests/fixtures/good and checks the result.
# Usage: bash tests/run.sh
cd "$(dirname "$0")/.." || exit 1
S=$PWD/src/sprint-spec-workflow/check_docs.sh
G=$PWD/tests/fixtures/good
pass=0 failed=0

# check <name> <expected exit> <text the output must contain> <shell edit to the fixture copy>
check() {
  t=$(mktemp -d); cp -r "$G"/. "$t"
  out=$(cd "$t" && { eval "$4"; rm -f docs/*.bak tests/*.bak; bash "$S" 2>&1; }); code=$?
  rm -rf "$t"
  if [ "$code" = "$2" ] && grep -qF -- "$3" <<<"$out"; then pass=$((pass + 1))
  else failed=$((failed + 1)); echo "FAIL: $1 (exit $code, wanted $2 and \"$3\")"; sed 's/^/    /' <<<"$out"; fi
}

check "good fixture passes"                 0 "docs OK" ":"
check "indented and bold criteria counted"  0 "criteria: 3" ":"
check "missing docs fail"                   1 "missing: docs/Implementation.md" "rm -r docs"
check "missing tests dir fails"             1 "missing: tests" "rm -r tests"
check "no criteria fails"                   1 "no acceptance criteria" "sed -i.bak '/AC[0-9]/d' docs/Implementation.md"
check "criterion not in Test_scenarios"     1 "unmapped: AC1.1.2" "sed -i.bak '/AC1.1.2/d' docs/Test_scenarios.md"
check "bold criterion with no test"         1 "no test: AC1.1.2" "sed -i.bak '/AC1_1_2/d' tests/test_auth.py"
check "AC1.1.10 doesn't cover AC1.1.1"      1 "no test: AC1.1.1" "sed -i.bak 's/AC1_1_1_/AC1_1_10_/' tests/test_auth.py"
check "bold High threat needs a test"       1 "no security test: S1.2" "echo '| S1.2 | IDOR | Notes | **High** | Owner check | | ⬜ |' >> docs/Security_issues.md"
check "lowercase high threat needs a test"  1 "no security test: S1.3" "echo '| S1.3 | XSS | Notes | high | Escape | | ⬜ |' >> docs/Security_issues.md"
check "High audit finding needs a test"     1 "no security test: A1" "echo '| A1 | SQLi in search | High | ... | ... | ⬜ |' >> docs/Security_issues.md"
check "started sprint: missing file fails"  1 "missing: app/auth.py" "rm app/auth.py"
check "started sprint: needs tests, files"  1 "no test: AC2.1.1" "sed -i.bak 's/| ⬜ |/| 🟡 |/' docs/Implementation.md"
check "started sprint: planned file"        1 "missing: app/share.py" "sed -i.bak 's/| ⬜ |/| 🟡 |/' docs/Implementation.md"
check "path with a space"                   1 "missing: app/my notes.md" "echo 'See \`app/my notes.md\`' > docs/Handoff.md"
check "NFR with no criterion"           1 "NFR with no criterion: NFR-4" "echo '| NFR-4 | Search < 300 ms | k6 | |' >> docs/Architecture.md"
check "NFR naming a missing criterion"     1 "doesn't exist: NFR-5 (AC9.9.9)" "echo '| NFR-5 | Fast | k6 | AC9.9.9 |' >> docs/Architecture.md"
check "CRLF docs pass"                      0 "docs OK" "sed -i.bak 's/\$/\r/' docs/*.md"

echo "$pass passed, $failed failed"
[ "$failed" = 0 ]
