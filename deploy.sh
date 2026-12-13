#!/usr/bin/env bash
# EduPortal: розгортання на чистому Ubuntu Server (у тому числі Oracle Cloud, x86 і ARM).
#
#   sudo ./deploy.sh --subdomain eduportal-alina --token XXXXXXXX-XXXX-...   # домен DuckDNS і HTTPS
#   sudo ./deploy.sh                                                         # лише HTTP за IP
#
# Додатково: --email you@example.com (листи Let's Encrypt), --staging (тестовий сертифікат).
# Якщо порти 80/443 уже зайняв Caddy: --caddy (EduPortal слухає лише 127.0.0.1:8080,
# а Caddy проксіює домен і сам отримує сертифікат). --local-port 8090 змінює локальний порт.
# Повторний запуск оновлює код і перезбирає контейнери, паролі й дані зберігаються.
set -euo pipefail

if [ "$(id -u)" -ne 0 ]; then exec sudo -E bash "$0" "$@"; fi
cd "$(dirname "$(readlink -f "$0")")"

ENV_FILE=docker/.env
COMPOSE=(docker compose -f docker/compose.yml)

say()  { printf '\n\033[1;36m==> %s\033[0m\n' "$*"; }
ok()   { printf '    \033[32m%s\033[0m\n' "$*"; }
warn() { printf '    \033[33m%s\033[0m\n' "$*"; }
die()  { printf '\n\033[31m[ПОМИЛКА] %s\033[0m\n' "$*"; exit 1; }

# ---------- попередні значення з docker/.env ----------
get_env() { [ -f "$ENV_FILE" ] && grep -E "^$1=" "$ENV_FILE" | tail -1 | cut -d= -f2- || true; }
DUCKDNS_SUBDOMAIN="$(get_env DUCKDNS_SUBDOMAIN)"
DUCKDNS_TOKEN="$(get_env DUCKDNS_TOKEN)"
LETSENCRYPT_EMAIL="$(get_env LETSENCRYPT_EMAIL)"
LETSENCRYPT_STAGING="$(get_env LETSENCRYPT_STAGING)"
DB_PASSWORD="$(get_env DB_PASSWORD)"
DB_ROOT_PASSWORD="$(get_env DB_ROOT_PASSWORD)"
APP_KEY="$(get_env APP_KEY)"
ADMIN_PASSWORD="$(get_env ADMIN_PASSWORD)"
PROXY_MODE="$(get_env PROXY_MODE)"
LOCAL_PORT="$(get_env LOCAL_PORT)"

while [ $# -gt 0 ]; do
    case "$1" in
        --subdomain) DUCKDNS_SUBDOMAIN="${2%.duckdns.org}"; shift 2 ;;
        --token)     DUCKDNS_TOKEN="$2"; shift 2 ;;
        --email)     LETSENCRYPT_EMAIL="$2"; shift 2 ;;
        --staging)   LETSENCRYPT_STAGING=1; shift ;;
        --http-only) DUCKDNS_SUBDOMAIN=""; DUCKDNS_TOKEN=""; shift ;;
        --caddy)     PROXY_MODE=caddy; shift ;;
        --local-port) LOCAL_PORT="$2"; shift 2 ;;
        -h|--help)   sed -n '2,12p' "$0"; exit 0 ;;
        *) die "Невідомий параметр: $1 (див. --help)" ;;
    esac
done

# ---------- 1. Docker ----------
say "Docker"
if ! command -v docker >/dev/null 2>&1 || ! docker compose version >/dev/null 2>&1; then
    apt-get update -y
    apt-get install -y ca-certificates curl
    curl -fsSL https://get.docker.com | sh
fi
systemctl enable --now docker >/dev/null 2>&1 || true
ok "$(docker --version), $(docker compose version --short 2>/dev/null || echo compose)"
if [ -n "${SUDO_USER:-}" ] && ! id -nG "$SUDO_USER" | grep -qw docker; then
    usermod -aG docker "$SUDO_USER" && ok "Користувача $SUDO_USER додано до групи docker (діє після перелогіну)"
fi

# ---------- 2. Swap для машин з малим обсягом пам'яті ----------
mem_mb=$(awk '/MemTotal/ {print int($2/1024)}' /proc/meminfo)
if [ "$mem_mb" -lt 2000 ] && ! swapon --show | grep -q .; then
    say "Swap 2 ГБ (RAM ${mem_mb} МБ, інакше збірка може не вміститися)"
    fallocate -l 2G /swapfile && chmod 600 /swapfile && mkswap /swapfile >/dev/null && swapon /swapfile
    grep -q '^/swapfile' /etc/fstab || echo '/swapfile none swap sw 0 0' >> /etc/fstab
    ok "Swap увімкнено"
fi

# ---------- Хто тримає порт 80 ----------
holder80="$(ss -ltnpH 'sport = :80' 2>/dev/null | grep -o 'users:(("[^"]*' | head -1 | cut -d'"' -f2 || true)"
if [ "$PROXY_MODE" != "caddy" ] && [ -n "$holder80" ] && [ "$holder80" != "docker-proxy" ]; then
    die "Порт 80 зайнятий процесом $holder80. Якщо це Caddy, запустіть з --caddy, тоді обидва сайти працюватимуть поруч."
fi
if [ "$PROXY_MODE" = "caddy" ]; then
    command -v caddy >/dev/null 2>&1 && [ -f /etc/caddy/Caddyfile ] || die "Режим --caddy: не знайдено caddy або /etc/caddy/Caddyfile."
    if [ -z "$LOCAL_PORT" ]; then
        for p in $(seq 8080 8099); do
            ss -ltnH "sport = :$p" | grep -q . || { LOCAL_PORT=$p; break; }
        done
    fi
    [ -n "$LOCAL_PORT" ] || die "Немає вільного локального порту 8080-8099."
fi

# ---------- 3. Брандмауер (на Ubuntu в Oracle Cloud діє правило REJECT) ----------
say "Порти 80 і 443"
for port in 80 443; do
    if ! iptables -C INPUT -p tcp -m state --state NEW --dport "$port" -j ACCEPT 2>/dev/null; then
        pos=$(iptables -L INPUT -n --line-numbers | awk '$2=="REJECT" {print $1; exit}')
        iptables -I INPUT "${pos:-1}" -p tcp -m state --state NEW --dport "$port" -j ACCEPT
    fi
done
if command -v netfilter-persistent >/dev/null 2>&1; then
    netfilter-persistent save >/dev/null 2>&1 && ok "Правила iptables збережено"
elif [ -d /etc/iptables ]; then
    iptables-save > /etc/iptables/rules.v4 && ok "Правила записано в /etc/iptables/rules.v4"
fi
if command -v ufw >/dev/null 2>&1 && ufw status | grep -q 'Status: active'; then
    ufw allow 80/tcp >/dev/null; ufw allow 443/tcp >/dev/null; ok "ufw: 80 і 443 відкрито"
fi
ok "iptables: 80 і 443 дозволено. В Oracle також потрібні Ingress Rules у Security List."

# ---------- 4. Налаштування docker/.env ----------
say "Налаштування"
rnd() { openssl rand -hex 16; }
[ -n "$DB_PASSWORD" ]      || DB_PASSWORD="$(rnd)"
[ -n "$DB_ROOT_PASSWORD" ] || DB_ROOT_PASSWORD="$(rnd)"
[ -n "$APP_KEY" ]          || APP_KEY="base64:$(openssl rand -base64 32)"
[ -n "$ADMIN_PASSWORD" ]   || ADMIN_PASSWORD="$(openssl rand -base64 18 | tr -dc 'A-Za-z0-9' | head -c 14)"

PUBLIC_IP="$(curl -fsS --max-time 10 https://checkip.amazonaws.com 2>/dev/null | tr -d '[:space:]' || true)"
[ -n "$PUBLIC_IP" ] || PUBLIC_IP="$(hostname -I | awk '{print $1}')"

HTTP_BIND=80; HTTPS_BIND=443; TRUSTED_PROXIES=""
if [ -n "$DUCKDNS_SUBDOMAIN" ] && [ -n "$DUCKDNS_TOKEN" ]; then
    SITE_DOMAIN="$DUCKDNS_SUBDOMAIN.duckdns.org"
    DOMAIN="$SITE_DOMAIN"
    APP_URL="https://$SITE_DOMAIN"
    SESSION_SECURE_COOKIE=true
    resp="$(curl -fsS --max-time 20 "https://www.duckdns.org/update?domains=$DUCKDNS_SUBDOMAIN&token=$DUCKDNS_TOKEN&ip=" || true)"
    [ "$resp" = "OK" ] || die "DuckDNS відповів «${resp:-нічого}». Перевірте піддомен і токен на duckdns.org."
    ok "DuckDNS: $SITE_DOMAIN -> $PUBLIC_IP"
else
    SITE_DOMAIN=""
    DOMAIN=""
    APP_URL="http://$PUBLIC_IP"
    SESSION_SECURE_COOKIE=false
    warn "DuckDNS не задано: сайт працюватиме по HTTP за IP."
fi

if [ "$PROXY_MODE" = "caddy" ]; then
    # TLS і сертифікат робить Caddy, nginx у контейнері слухає лише локальний порт.
    [ -n "$SITE_DOMAIN" ] || die "Режим --caddy потребує --subdomain і --token."
    DOMAIN=""
    HTTP_BIND="127.0.0.1:$LOCAL_PORT"
    HTTPS_BIND="127.0.0.1:$((LOCAL_PORT + 1000))"
    TRUSTED_PROXIES="*"
    ok "Режим Caddy: $SITE_DOMAIN -> 127.0.0.1:$LOCAL_PORT"
fi

umask 077
cat > "$ENV_FILE" <<ENV
# Створено deploy.sh $(date '+%F %T'). Не публікуйте цей файл.
APP_URL=$APP_URL
APP_KEY=$APP_KEY
DB_PASSWORD=$DB_PASSWORD
DB_ROOT_PASSWORD=$DB_ROOT_PASSWORD
ADMIN_PASSWORD=$ADMIN_PASSWORD
SESSION_SECURE_COOKIE=$SESSION_SECURE_COOKIE
DOMAIN=$DOMAIN
DUCKDNS_SUBDOMAIN=$DUCKDNS_SUBDOMAIN
DUCKDNS_TOKEN=$DUCKDNS_TOKEN
LETSENCRYPT_EMAIL=$LETSENCRYPT_EMAIL
LETSENCRYPT_STAGING=${LETSENCRYPT_STAGING:-0}
PROXY_MODE=$PROXY_MODE
LOCAL_PORT=$LOCAL_PORT
HTTP_BIND=$HTTP_BIND
HTTPS_BIND=$HTTPS_BIND
TRUSTED_PROXIES=$TRUSTED_PROXIES
ENV
umask 022
ok "Записано $ENV_FILE"

# ---------- 5. Збірка й запуск ----------
say "Збірка і запуск контейнерів (перший раз 5-10 хвилин)"
"${COMPOSE[@]}" up -d --build --remove-orphans

# ---------- 6. Caddy ----------
if [ "$PROXY_MODE" = "caddy" ]; then
    say "Caddy"
    CADDYFILE=/etc/caddy/Caddyfile
    if grep -q "# eduportal-begin" "$CADDYFILE"; then
        sed -i '/# eduportal-begin/,/# eduportal-end/d' "$CADDYFILE"
    fi
    cp "$CADDYFILE" "$CADDYFILE.bak-eduportal"
    cat >> "$CADDYFILE" <<CADDY

# eduportal-begin (додано deploy.sh)
$SITE_DOMAIN {
    encode gzip
    reverse_proxy 127.0.0.1:$LOCAL_PORT
}
# eduportal-end
CADDY
    if caddy validate --config "$CADDYFILE" --adapter caddyfile >/dev/null 2>&1; then
        systemctl reload caddy
        ok "Додано блок $SITE_DOMAIN, Caddy перезавантажено (копія: $CADDYFILE.bak-eduportal)"
    else
        cp "$CADDYFILE.bak-eduportal" "$CADDYFILE"
        die "Caddyfile не пройшов перевірку, зміни скасовано."
    fi
fi

say "Перевірка"
check_url="http://127.0.0.1/"
[ "$PROXY_MODE" = "caddy" ] && check_url="http://127.0.0.1:$LOCAL_PORT/"
for _ in $(seq 1 60); do
    code=$(curl -s -o /dev/null -w '%{http_code}' "$check_url" || true)
    [ "$code" = "200" ] || [ "$code" = "301" ] && break
    sleep 3
done
if [ "$code" = "200" ] || [ "$code" = "301" ]; then ok "Сайт відповідає (HTTP $code)"; else
    warn "Сайт ще не відповідає (HTTP $code). Журнал: docker compose -f docker/compose.yml logs app web"; fi

echo
echo "Готово."
echo "  Сайт:           $APP_URL"
[ -n "$DOMAIN" ] && echo "                  (сертифікат з'явиться за 1-2 хвилини, до того працює http://$DOMAIN)"
echo "  Адміністратор:  admin@eduportal.test / $ADMIN_PASSWORD"
echo "  Слухачі:        alisa@eduportal.test та інші / DemoPass123!"
echo "  Журнали:        sudo docker compose -f docker/compose.yml logs -f"
echo "  Сертифікат:     sudo docker compose -f docker/compose.yml logs certbot"
