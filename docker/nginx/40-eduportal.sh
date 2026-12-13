#!/bin/sh
# Вибирає конфіг nginx: http.conf, поки сертифіката немає, і https.conf, коли certbot його отримав.
# Фоновий цикл раз на хвилину перевіряє сертифікат і раз на 12 годин перезавантажує nginx,
# щоб підхопити продовжений сертифікат.
CONF=/etc/nginx/conf.d/eduportal.conf

render() {
    if [ -n "$DOMAIN" ] && [ -f "/etc/letsencrypt/live/$DOMAIN/fullchain.pem" ]; then
        src=https.conf
    else
        src=http.conf
    fi
    sed "s/__DOMAIN__/$DOMAIN/g" "/etc/nginx/eduportal/$src" > "$CONF.new"
    if cmp -s "$CONF.new" "$CONF"; then
        rm -f "$CONF.new"
        return 1
    fi
    mv "$CONF.new" "$CONF"
    echo "eduportal: активний конфіг $src"
    return 0
}

render || true

(
    n=0
    while sleep 60; do
        n=$((n + 1))
        if render || [ $((n % 720)) -eq 0 ]; then
            nginx -t -q && nginx -s reload
        fi
    done
) &
