#!/bin/sh
# Local gate: code style, static analysis and tests, on the working tree as it
# is now (workflow.md §6). There is no CI workflow yet; when one is added, it
# runs these same checks in this order.
# Never touches the dev database: a throwaway stack starts with its own MySQL,
# kept in memory and seeded from _mysql/, and is removed at the end.
set -eu
cd "$(dirname "$0")/.."

stack() {
  docker compose --env-file .env.example -p mvc_rest_api_gate \
    -f compose.yaml -f ops/compose.gate.yaml "$@"
}

fail() {
  echo "Gate failed: $1" >&2
  exit 1
}

logs=$(mktemp -d)
trap 'stack down --timeout 2 >/dev/null 2>&1; rm -rf "$logs"' EXIT
trap 'exit 130' INT TERM

# An interrupted run can leave its stack behind, with a database that isn't fresh
stack down --timeout 2 >/dev/null 2>&1

echo "==> build"
stack build >"$logs/build" 2>&1 || { cat "$logs/build" >&2; fail "build"; }

# Neither check needs the database, so they run while MySQL starts
check="docker run --rm --network none api_php_apache_gate"
$check vendor/bin/phpcs >"$logs/style" 2>&1 &
style=$!
$check vendor/bin/phpstan analyse --no-progress --memory-limit=512M >"$logs/analysis" 2>&1 &
analysis=$!
started=0
stack up -d --wait >"$logs/up" 2>&1 || started=$?

failed=""
echo "==> code style"
wait "$style" || failed="$failed code-style"
cat "$logs/style"

echo "==> static analysis"
wait "$analysis" || failed="$failed static-analysis"
cat "$logs/analysis"

echo "==> tests"
if [ "$started" -eq 0 ]; then
  stack exec -T api_php_apache vendor/bin/phpunit || failed="$failed tests"
else
  cat "$logs/up" >&2
  failed="$failed tests(stack-did-not-start)"
fi

[ -z "$failed" ] || fail "$failed"
echo "Gate passed: code style, static analysis, tests. Nothing skipped. Database: throwaway MySQL."
