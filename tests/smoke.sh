#!/usr/bin/env bash
# Checks a running site through the web server.
# Usage: tests/smoke.sh https://localhost
set -uo pipefail

base="${1:?Usage: tests/smoke.sh <base url>}"
root="$(cd "$(dirname "$0")/.." && pwd)"
probe="$root/public/media/smoke-probe.php"
failed=0

echo '<?php echo "EXECUTED";' > "$probe"
trap 'rm -f "$probe"' EXIT

pass() { echo "ok    $1"; }
fail() { echo "FAIL  $1"; failed=1; }

request() { curl -sk --max-time 10 --path-as-is "$@"; }

status() {
	local actual
	actual="$(request -o /dev/null -w '%{http_code}' "$base$2")"
	if [ "$actual" = "$1" ]; then pass "$1 $2"; else fail "$2: expected $1, got $actual"; fi
}

for path in / /en /blog /en/journal /about /robots.txt /llms.txt /sitemap.xml /.well-known/security.txt; do
	status 200 "$path"
done

for path in /does-not-exist /.env /foo/.env /dist/.vite/manifest.json /media/smoke-probe.php; do
	status 404 "$path"
done

# URLs in the page must match the address the visitor uses.
html="$(request "$base/")"
if grep -qF "<link rel=\"canonical\" href=\"$base\">" <<< "$html"; then
	pass "canonical is $base"
else
	fail "canonical is not $base"
fi

# Built assets load and are immutable, missing ones must not be.
asset="$(grep -oE '/dist/assets/[^"]+\.js' <<< "$html" | head -n 1)"
if [ -n "$asset" ]; then
	status 200 "$asset"
	if request -o /dev/null -D - "$base$asset" | grep -qi '^cache-control:.*immutable'; then
		pass "asset is immutable"
	else
		fail "asset is not immutable"
	fi
else
	fail "no built script in the page"
fi

if request -o /dev/null -D - "$base/dist/assets/missing.js" | grep -qi 'immutable'; then
	fail "missing asset is immutable"
else
	pass "missing asset is not immutable"
fi

exit "$failed"
