#!/usr/bin/env bash
set -euo pipefail
umask 077
: "${PGDATABASE:?Set PGDATABASE}"
: "${BACKUP_DIR:?Set BACKUP_DIR}"
mkdir -p -- "$BACKUP_DIR"
tmp=$(mktemp "$BACKUP_DIR/.dump.XXXXXX")
trap 'rm -f -- "$tmp"' EXIT
pg_dump --format=custom --file="$tmp"
pg_restore --list "$tmp" >/dev/null
out="$BACKUP_DIR/gestock-$(date -u +%Y%m%dT%H%M%SZ)-$$.dump"
mv -- "$tmp" "$out"
printf '%s\n' "$out"
