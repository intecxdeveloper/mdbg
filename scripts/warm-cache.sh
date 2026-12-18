#!/usr/bin/env bash
#
# warm-cache.sh
# -------------
# Every run:
#   1) php artisan optimize:clear
#   2) rebuild Laravel caches (config/route/view)
#   3) login to the app
#   4) warm GET/POST data endpoints (session cookie)
#   5) optionally warm upstream MDBG / EPBT / GeoServer URLs
#
# Usage (prod):
#   # one-shot (recommended with cron every 10 minutes)
#   /var/www/mdbg_front/scripts/warm-cache.sh
#
#   # continuous loop every 10 minutes
#   /var/www/mdbg_front/scripts/warm-cache.sh --daemon
#
# Cron example (every 10 minutes):
#   */10 * * * * /var/www/mdbg_front/scripts/warm-cache.sh >> /var/log/mdbg-warm-cache.log 2>&1
#
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ENV_FILE="${WARM_ENV_FILE:-$SCRIPT_DIR/warm-cache.env}"
DAEMON=0

for arg in "$@"; do
    case "$arg" in
        --daemon|-d) DAEMON=1 ;;
        --help|-h)
            sed -n '2,25p' "$0"
            exit 0
            ;;
    esac
done

if [[ -f "$ENV_FILE" ]]; then
    # shellcheck disable=SC1090
    set -a
    # shellcheck disable=SC1091
    source "$ENV_FILE"
    set +a
fi

APP_DIR="${WARM_APP_DIR:-$(cd "$SCRIPT_DIR/.." && pwd)}"
BASE_URL="${WARM_BASE_URL:-http://127.0.0.1}"
EMAIL="${WARM_EMAIL:-}"
PASSWORD="${WARM_PASSWORD:-}"
INTERVAL="${WARM_INTERVAL_SECONDS:-600}"
WARM_UPSTREAM="${WARM_UPSTREAM:-1}"
API_URL="${WARM_API_URL:-}"
EPBT_URL="${WARM_EPBT_URL:-}"
GEOSERVER_WFS_URL="${WARM_GEOSERVER_WFS_URL:-}"
CONNECT_TIMEOUT="${WARM_CONNECT_TIMEOUT:-10}"
MAX_TIME="${WARM_MAX_TIME:-120}"
PHP_BIN="${WARM_PHP_BIN:-php}"
COOKIE_JAR="$(mktemp -t mdbg-warm-XXXXXX.jar)"
LOG_PREFIX="[warm-cache]"

cleanup() {
    rm -f "$COOKIE_JAR"
}
trap cleanup EXIT

log() {
    echo "$(date '+%Y-%m-%d %H:%M:%S') $LOG_PREFIX $*"
}

require_cmd() {
    command -v "$1" >/dev/null 2>&1 || {
        log "ERROR: required command not found: $1"
        exit 1
    }
}

csrf_from_html() {
    # Prefer meta csrf-token, then hidden _token input.
    local html="$1"
    local token
    token="$(printf '%s' "$html" | sed -n 's/.*name="csrf-token" content="\([^"]*\)".*/\1/p' | head -n1)"
    if [[ -z "$token" ]]; then
        token="$(printf '%s' "$html" | sed -n 's/.*name="_token" value="\([^"]*\)".*/\1/p' | head -n1)"
    fi
    printf '%s' "$token"
}

http_get() {
    local url="$1"
    local code
    code="$(curl -sS -o /dev/null -w '%{http_code}' \
        --connect-timeout "$CONNECT_TIMEOUT" \
        --max-time "$MAX_TIME" \
        -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
        -H 'Accept: text/html,application/json' \
        -L "$url" || true)"
    log "GET  $code  $url"
}

http_get_json() {
    local url="$1"
    local code
    code="$(curl -sS -o /dev/null -w '%{http_code}' \
        --connect-timeout "$CONNECT_TIMEOUT" \
        --max-time "$MAX_TIME" \
        -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
        -H 'Accept: application/json' \
        -L "$url" || true)"
    log "GET  $code  $url"
}

http_post_json() {
    local url="$1"
    local body="$2"
    local csrf="$3"
    local code
    code="$(curl -sS -o /dev/null -w '%{http_code}' \
        --connect-timeout "$CONNECT_TIMEOUT" \
        --max-time "$MAX_TIME" \
        -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
        -H 'Accept: application/json' \
        -H 'Content-Type: application/json' \
        -H "X-CSRF-TOKEN: $csrf" \
        -H 'X-Requested-With: XMLHttpRequest' \
        -X POST \
        --data "$body" \
        -L "$url" || true)"
    log "POST $code  $url"
}

http_post_form() {
    local url="$1"
    local csrf="$2"
    shift 2
    local code
    code="$(curl -sS -o /dev/null -w '%{http_code}' \
        --connect-timeout "$CONNECT_TIMEOUT" \
        --max-time "$MAX_TIME" \
        -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
        -H 'Accept: application/json,text/html' \
        -H "X-CSRF-TOKEN: $csrf" \
        -H 'X-Requested-With: XMLHttpRequest' \
        -X POST \
        "$@" \
        -L "$url" || true)"
    log "POST $code  $url"
}

artisan_clear_and_rebuild() {
    log "Running artisan optimize:clear in $APP_DIR"
    (
        cd "$APP_DIR"
        "$PHP_BIN" artisan optimize:clear
        # Rebuild after clear so prod stays fast.
        "$PHP_BIN" artisan config:cache || true
        "$PHP_BIN" artisan route:cache || true
        "$PHP_BIN" artisan view:cache || true
        "$PHP_BIN" artisan event:cache >/dev/null 2>&1 || true
        warm_lot_snap
    )
    log "Artisan cache clear + rebuild done"
}

warm_lot_snap() {
    local snap_file="$APP_DIR/database/data/smartassessment/lot-snap-overrides.json"
    local generate="${WARM_LOT_SNAP_GENERATE:-0}"

    if [[ "$generate" == "1" || ! -f "$snap_file" ]]; then
        log "Generating Smart Assessment NDCDB lot snap"
        "$PHP_BIN" artisan smartassessment:lot-snap --generate || {
            log "WARN: lot-snap generate failed"
            return 0
        }
        return 0
    fi

    log "Lot snap file present; leaving current enable/revert state"
    "$PHP_BIN" artisan smartassessment:lot-snap || true
}

login() {
    if [[ -z "$EMAIL" || -z "$PASSWORD" ]]; then
        log "ERROR: WARM_EMAIL and WARM_PASSWORD must be set (see scripts/warm-cache.env.example)"
        exit 1
    fi

    log "Logging in as $EMAIL via $BASE_URL/login"
    local login_html csrf
    login_html="$(curl -sS \
        --connect-timeout "$CONNECT_TIMEOUT" \
        --max-time "$MAX_TIME" \
        -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
        -L "$BASE_URL/login")"
    csrf="$(csrf_from_html "$login_html")"

    if [[ -z "$csrf" ]]; then
        log "ERROR: could not extract CSRF token from /login"
        exit 1
    fi

    local code
    code="$(curl -sS -o /dev/null -w '%{http_code}' \
        --connect-timeout "$CONNECT_TIMEOUT" \
        --max-time "$MAX_TIME" \
        -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
        -X POST "$BASE_URL/login" \
        -H "Content-Type: application/x-www-form-urlencoded" \
        --data-urlencode "_token=$csrf" \
        --data-urlencode "email=$EMAIL" \
        --data-urlencode "password=$PASSWORD" \
        -L || true)"

    if [[ "$code" != "200" && "$code" != "302" ]]; then
        log "ERROR: login failed with HTTP $code"
        exit 1
    fi

    # Confirm session by hitting dashboard.
    local dash
    dash="$(curl -sS -o /dev/null -w '%{http_code}' \
        --connect-timeout "$CONNECT_TIMEOUT" \
        --max-time "$MAX_TIME" \
        -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
        -L "$BASE_URL/dashboard" || true)"
    log "Login OK (login=$code dashboard=$dash)"
}

fresh_csrf() {
    local html
    html="$(curl -sS \
        --connect-timeout "$CONNECT_TIMEOUT" \
        --max-time "$MAX_TIME" \
        -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
        -L "$BASE_URL/dashboard")"
    csrf_from_html "$html"
}

warm_app_pages() {
    log "Warming authenticated pages (GET)"
    local paths=(
        /dashboard
        /eis
        /eis/report
        /license
        /license/gis
        /license/report
        /facility
        /facility/gis
        /facility/report
        /facility/data/sewaan-status-gis
        /emarris
        /emarris/gis
        /emarris/gis/bonggol
        /emarris/gis/papan-tanda
        /emarris/gis/tiang-lampu
        /emarris/laporan
        /emarris/laporan/statistik
        /smartassessment
        /smartassessment/gis
        /smartassessment/gis/premis
        /smartassessment/gis/cukai
        /smartassessment/gis/mukim
        /smartassessment/laporan
        /smartassessment/laporan/statistik
        /dronedata
        /dronedata/gis
        /profile
    )

    local path
    for path in "${paths[@]}"; do
        http_get "${BASE_URL}${path}"
    done
}

warm_app_data_apis() {
    log "Warming data APIs (GET)"
    local paths=(
        /emarris/data/dashboard
        /emarris/data/report-options
        /emarris/data/layer/bonggol?limit=500
        /emarris/data/layer/papan_tanda?limit=500
        /emarris/data/layer/tiang_lampu?limit=500
        /smartassessment/data/config
        /smartassessment/data/dashboard
        /smartassessment/data/statistics
        /smartassessment/data/kawasan-operasi
        /smartassessment/data/lot-snap
        /smartassessment/data/status-bayaran-gis
        /smartassessment/data/report-options
        /smartassessment/data/report?type=taksiran
        /smartassessment/data/report?type=cbk
        /smartassessment/data/layer/penilaian?limit=1000
        /smartassessment/data/layer/cbk?limit=1000
        /dronedata/data/dashboard
        /dronedata/data/aerial-view
        /dronedata/data/kawasan-operasi
        /facility/data/sewaan-status-gis
    )

    local path
    for path in "${paths[@]}"; do
        http_get_json "${BASE_URL}${path}"
    done
}

warm_app_post_apis() {
    log "Warming safe POST report/options endpoints"
    local csrf
    csrf="$(fresh_csrf)"
    if [[ -z "$csrf" ]]; then
        log "WARN: no CSRF for POST warm; skipping POST endpoints"
        return
    fi

    # Lightweight option/data warmers (no destructive writes).
    http_post_json "${BASE_URL}/eis/report/options" \
        '{"type":"taksiran","primary":"Semua"}' "$csrf"
    http_post_json "${BASE_URL}/license/report/options" \
        '{"type":"lesen","primary":"Semua"}' "$csrf"
    http_post_form "${BASE_URL}/facility/report/options" "$csrf" \
        --data-urlencode "_token=$csrf" \
        --data-urlencode "type=harta" \
        --data-urlencode "mukim=Semua"
    http_post_form "${BASE_URL}/facility/report/jenis-harta" "$csrf" \
        --data-urlencode "_token=$csrf" \
        --data-urlencode "mukim=Semua"

    http_get_json "${BASE_URL}/emarris/data/report?type=Semua"
    http_get_json "${BASE_URL}/smartassessment/data/report-filter-options?type=taksiran&data=Semua"
    http_get_json "${BASE_URL}/smartassessment/data/report-filter-options?type=cbk&data=Semua"
}

warm_upstream() {
    if [[ "$WARM_UPSTREAM" != "1" ]]; then
        log "Skipping upstream warm (WARM_UPSTREAM=$WARM_UPSTREAM)"
        return
    fi

    log "Warming upstream MDBG / EPBT / GeoServer endpoints"
    local url

    if [[ -n "$API_URL" ]]; then
        for url in \
            "$API_URL/assessment/penilaian_data" \
            "$API_URL/assessment/penilaian_lokasi" \
            "$API_URL/assessment/filtered_tamanPenilaian" \
            "$API_URL/list_sewaan" \
            "$API_URL/list_harta" \
            "$API_URL/facility/facilityDashboard" \
            "$API_URL/marris_dashboard" \
            "$API_URL/marris/getMarrisData"
        do
            http_get_json "$url"
        done
    fi

    if [[ -n "$EPBT_URL" ]]; then
        for url in \
            "$EPBT_URL/get_status_bayaran_taksiran.php" \
            "$EPBT_URL/get_status_bayaran_taksiran_gis.json" \
            "$EPBT_URL/get_status_bayaran_sewaan_gis.json" \
            "$EPBT_URL/get_status_bayaran_sewaan.php"
        do
            http_get_json "$url"
        done
    fi

    if [[ -n "$GEOSERVER_WFS_URL" ]]; then
        http_get_json "${GEOSERVER_WFS_URL}?service=WFS&version=1.1.0&request=GetFeature&typeName=MDBG:Penilaian&outputFormat=application/json&maxFeatures=50&srsName=EPSG:4326"
        http_get_json "${GEOSERVER_WFS_URL}?service=WFS&version=1.1.0&request=GetFeature&typeName=MDBG:CBK&outputFormat=application/json&maxFeatures=50&srsName=EPSG:4326"
    fi
}

run_once() {
    log "===== warm-cache start ====="
    require_cmd curl
    require_cmd "$PHP_BIN"

    if [[ ! -f "$APP_DIR/artisan" ]]; then
        log "ERROR: artisan not found in WARM_APP_DIR=$APP_DIR"
        exit 1
    fi

    artisan_clear_and_rebuild
    login
    warm_app_pages
    warm_app_data_apis
    warm_app_post_apis
    warm_upstream
    log "===== warm-cache finished ====="
}

main() {
    if [[ "$DAEMON" -eq 1 ]]; then
        log "Daemon mode: interval ${INTERVAL}s"
        while true; do
            run_once || log "WARN: run failed; will retry after interval"
            log "Sleeping ${INTERVAL}s..."
            sleep "$INTERVAL"
        done
    else
        run_once
    fi
}

main
