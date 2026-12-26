#!/bin/sh
# End-to-end checks against the running container. Run from any directory:
#   sh tests/smoke.sh
# Needs docker compose and curl on the host. It restarts this project's
# container once and deletes only the record it creates.
set -u

cd "$(dirname "$0")/.." || exit 1

address=$(docker compose port web 8080) || { echo "Container is not running."; exit 1; }
BASE="http://$address"
TMP=$(mktemp -d) || exit 1
JAR="$TMP/cookies"
EMAIL="smoke-$(date +%s)-$$@example.test"
PASSED=0
FAILED=0

cleanup() {
    docker compose exec -T web php /var/www/app/bin/contacts.php delete "$EMAIL" >/dev/null 2>&1
    rm -rf "$TMP"
}
trap cleanup EXIT

pass() { PASSED=$((PASSED + 1)); echo "PASS $1"; }
fail() { FAILED=$((FAILED + 1)); echo "FAIL $1"; }
expect() { if [ "$2" = "$3" ]; then pass "$1"; else fail "$1 (expected $2, got $3)"; fi; }
status() { curl -s -o /dev/null -w '%{http_code}' --max-time 10 "$@"; }

wait_healthy() {
    i=0
    while [ "$i" -lt 60 ]; do
        state=$(docker inspect -f '{{.State.Health.Status}}' "$(docker compose ps -q web)" 2>/dev/null)
        [ "$state" = "healthy" ] && return 0
        i=$((i + 1))
        sleep 2
    done
    return 1
}

echo "Target: $BASE"
if wait_healthy; then pass "container is healthy"; else fail "container is healthy"; fi

# PHP syntax of every PHP file in the image
if docker compose exec -T web sh -c 'for f in $(find /var/www/app -name "*.php"); do php -l "$f" >/dev/null || exit 1; done'; then
    pass "PHP syntax"
else
    fail "PHP syntax"
fi

# Pages and assets
curl -s --max-time 10 -c "$JAR" -b "$JAR" "$BASE/" > "$TMP/home.html"
expect "home returns 200" 200 "$(status "$BASE/")"
expect "privacy page returns 200" 200 "$(status "$BASE/privacy.php")"
for asset in css/styles.css js/boot.js js/main.js images/favicon.svg; do
    expect "asset $asset" 200 "$(status "$BASE/assets/$asset")"
done

# Internal anchors must point to existing ids
broken=""
for anchor in $(grep -o 'href="[^"]*#[a-z-]*"' "$TMP/home.html" | sed 's/.*#//; s/"$//' | sort -u); do
    grep -q "id=\"$anchor\"" "$TMP/home.html" || broken="$broken $anchor"
done
expect "internal anchors resolve" "" "$broken"

# Private files are not reachable
for path in src/Database.php storage/contacts.sqlite storage/app.key bin/contacts.php templates/header.php .env docker-compose.yml Dockerfile; do
    # Dotfiles answer 403; everything else outside the web root answers 404.
    code=$(status "$BASE/$path")
    case "$code" in
        403|404) pass "private /$path is not served" ;;
        *) fail "private /$path is not served (got $code)" ;;
    esac
done

# Contact form
TOKEN=$(sed -n 's/.*name="csrf_token" value="\([a-f0-9]*\)".*/\1/p' "$TMP/home.html" | head -n 1)

post() {
    curl -s -o "$TMP/body" -w '%{http_code}' --max-time 10 -c "$JAR" -b "$JAR" \
        -H 'Accept: application/json' "$@" "$BASE/contact.php"
}
submit() {
    # $1 token, $2 e-mail
    post --data-urlencode "csrf_token=$1" --data-urlencode "name=Pessoa de Teste" \
        --data-urlencode "email=$2" --data-urlencode "service=ia" \
        --data-urlencode "message=Mensagem sintetica de teste automatizado." \
        --data-urlencode "consent=1"
}

expect "GET contact.php is refused" 405 "$(status "$BASE/contact.php")"
expect "wrong CSRF token is refused" 403 "$(submit 0000 "$EMAIL")"
expect "empty fields are refused" 422 "$(post --data-urlencode "csrf_token=$TOKEN")"
expect "invalid e-mail is refused" 422 "$(submit "$TOKEN" "invalid-address")"
expect "valid submission is accepted" 200 "$(submit "$TOKEN" "$EMAIL")"

count() { docker compose exec -T web php /var/www/app/bin/contacts.php count "$EMAIL" | tr -d '\r\n'; }
expect "record saved in SQLite" 1 "$(count)"

docker compose restart web >/dev/null 2>&1
if wait_healthy; then pass "healthy after restart"; else fail "healthy after restart"; fi
expect "record survives restart" 1 "$(count)"

if docker compose logs web 2>&1 | grep -q '\[rocket-inside\] contact_saved'; then
    pass "application log written"
else
    fail "application log written"
fi

echo
curl -s -o /dev/null -w 'HTTP response time: %{time_total}s\n' "$BASE/"
docker stats --no-stream --format 'CPU: {{.CPUPerc}}  RAM: {{.MemUsage}}' "$(docker compose ps -q web)"
docker image inspect rocket-inside-lp:1.0.0 --format 'Image size (bytes): {{.Size}}'
echo "Passed: $PASSED  Failed: $FAILED"
[ "$FAILED" -eq 0 ]
