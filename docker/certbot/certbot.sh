#!/bin/sh
# Отримання й автопродовження сертифіката Let's Encrypt (HTTP-01 через nginx).
trap 'exit 0' TERM INT
pause() { sleep "$1" & wait $!; }

if [ -z "$DOMAIN" ]; then
    echo "DOMAIN не задано: HTTPS вимкнено, сайт працює по HTTP."
    while :; do pause 86400; done
fi

ARGS="--webroot -w /var/www/certbot --cert-name $DOMAIN -d $DOMAIN --agree-tos --non-interactive"
if [ -n "$LETSENCRYPT_EMAIL" ]; then
    ARGS="$ARGS --email $LETSENCRYPT_EMAIL --no-eff-email"
else
    ARGS="$ARGS --register-unsafely-without-email"
fi
[ "$LETSENCRYPT_STAGING" = "1" ] && ARGS="$ARGS --staging"

pause 15   # даємо nginx і DuckDNS час стартувати
while [ ! -f "/etc/letsencrypt/live/$DOMAIN/fullchain.pem" ]; do
    echo "Запит сертифіката для $DOMAIN"
    # shellcheck disable=SC2086
    certbot certonly $ARGS && break
    echo "Не вдалося. Перевірте, що $DOMAIN вказує на сервер і порт 80 відкритий. Повтор через 15 хв."
    pause 900
done
echo "Сертифікат є. Перевірка продовження двічі на добу."

while :; do
    pause 43200
    certbot renew --webroot -w /var/www/certbot --quiet
done
