#!/usr/bin/env bash
# Read-only local checks. No secrets, logs or configuration dumps.
set -u
check(){ printf '\n--- %s ---\n' "$1"; shift; "$@" || printf 'Check unavailable or failed\n'; }
check Date date -Is
check Disk df -h .
check Inodes df -i .
check PHP php -v
check PostgreSQL-client psql --version
check Node node --version
for service in nginx php8.4-fpm postgresql redis-server supervisor; do
 check "$service" systemctl is-active "$service"
done
if [[ -f artisan ]]; then
 check 'Vite manifest' test -r public/build/manifest.json
fi
printf '\nReview results locally; redact infrastructure details before sharing.\n'
