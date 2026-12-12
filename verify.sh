#!/usr/bin/env bash

set -uo pipefail

errors=0

check() {
  local label="$1"
  shift
  if "$@" >/dev/null 2>&1; then
    echo "✓ $label"
  else
    echo "✗ $label"
    errors=$((errors + 1))
  fi
}

check "frontend responds" curl --fail --silent http://localhost:5173/
check "backend liveness responds" curl --fail --silent http://localhost:8000/up
check "homepage API responds" curl --fail --silent http://localhost:8000/api/v1/homepage
check "admin login responds" curl --fail --silent http://localhost:8000/admin/login
check "readiness endpoint works" curl --fail --silent \
  -H 'X-Readiness-Token: local-readiness-token' \
  http://localhost:8000/api/ready
check "Mailpit responds" curl --fail --silent http://localhost:8025/
check "frontend production build passes" bash -c \
  'docker compose exec -T frontend env VITE_API_URL=http://localhost:8000 VITE_SITE_URL=http://localhost:5173 VITE_RECAPTCHA_SITE_KEY=local-check npm run build:dev'
check "backend tests pass" docker compose exec -T backend php artisan test

echo
echo "Intentional local vs production differences:"
echo "- HTTP instead of HTTPS and secure cookies"
echo "- Public local storage instead of Supabase Storage"
echo "- Mailpit SMTP instead of a production provider"
echo "- Database PostgreSQL from Docker instead of Supabase PostgreSQL"
echo "- Vite dev server instead of Vercel static hosting"

exit "$errors"
