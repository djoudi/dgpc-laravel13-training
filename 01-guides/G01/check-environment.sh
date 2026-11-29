#!/usr/bin/env bash
# Read-only inventory; no installation or secret collection.
set -u
fail=0
for tool in php composer git node npm psql; do
  if command -v "$tool" >/dev/null; then "$tool" --version | head -n 1; else echo "MISSING: $tool"; fail=1; fi
done
if command -v php >/dev/null; then
  for ext in pdo_pgsql mbstring xml curl zip; do
    php -r "exit(extension_loaded('$ext') ? 0 : 1);" || { echo "MISSING PHP EXTENSION: $ext"; fail=1; }
  done
fi
exit "$fail"
