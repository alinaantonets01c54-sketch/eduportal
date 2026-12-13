#!/bin/sh
# Оновлення IP піддомену DuckDNS кожні 5 хвилин.
trap 'exit 0' TERM INT
pause() { sleep "$1" & wait $!; }

if [ -z "$DUCKDNS_SUBDOMAIN" ] || [ -z "$DUCKDNS_TOKEN" ]; then
    echo "DuckDNS не налаштовано."
    while :; do pause 86400; done
fi

while :; do
    r=$(curl -fsS --max-time 20 "https://www.duckdns.org/update?domains=$DUCKDNS_SUBDOMAIN&token=$DUCKDNS_TOKEN&ip=" 2>&1)
    echo "$(date '+%F %T') DuckDNS $DUCKDNS_SUBDOMAIN.duckdns.org: $r"
    pause 300
done
