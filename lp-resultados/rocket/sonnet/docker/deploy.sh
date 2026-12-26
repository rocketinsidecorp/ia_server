#!/bin/sh
# Detects the private LAN address and a free port, then builds and starts the stack.
# An existing .env file is never overwritten.
set -eu

cd "$(dirname "$0")/.."

is_private() {
    case "$1" in
        10.*|192.168.*|172.1[6-9].*|172.2[0-9].*|172.3[01].*) return 0 ;;
        *) return 1 ;;
    esac
}

port_busy() {
    ss -Hltn | awk '{print $4}' | grep -Eq "[:.]$1\$"
}

if [ ! -f .env ]; then
    ip_addr=$(ip -4 route get 1.1.1.1 | awk '{for (i = 1; i < NF; i++) if ($i == "src") {print $(i + 1); exit}}')
    if [ -z "$ip_addr" ] || ! is_private "$ip_addr"; then
        echo "Could not detect a private LAN IPv4 address. Create .env from .env.example." >&2
        exit 1
    fi

    port=""
    for candidate in 8090 8089 8091 8092 8093 8094 8095 8096 8097 8098 8099; do
        if ! port_busy "$candidate"; then
            port=$candidate
            break
        fi
    done
    if [ -z "$port" ]; then
        echo "No free port between 8089 and 8099." >&2
        exit 1
    fi

    printf 'BIND_ADDRESS=%s\nHOST_PORT=%s\n' "$ip_addr" "$port" > .env
    echo "Created .env with BIND_ADDRESS=$ip_addr HOST_PORT=$port"
fi

docker compose up -d --build
echo "Access URL: http://$(docker compose port web 8080)"
