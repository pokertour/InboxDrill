#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    echo 'APP_KEY is required. Generate an independent 32-byte key before starting.' >&2
    exit 1
fi

case "${1:-web}" in
    init)
        if [ "${DB_CONNECTION:-sqlite}" = 'sqlite' ]; then
            : "${DB_DATABASE:=/var/lib/inboxdrill/inboxdrill.sqlite}"
            export DB_DATABASE
            touch "$DB_DATABASE"
        fi
        php artisan migrate --force
        exec php artisan inboxdrill:bootstrap
        ;;
    web)
        exec supervisord -c /etc/supervisord.conf
        ;;
    worker)
        exec php artisan queue:work database --sleep=2 --timeout=45 --max-time=3600
        ;;
    *)
        exec "$@"
        ;;
esac
