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
check "backend tests pass" docker compose exec -T \
  -e APP_ENV=testing \
  -e CACHE_STORE=array \
  -e DB_CONNECTION=sqlite \
  -e DB_DATABASE=:memory: \
  -e DB_URL= \
  -e INITIAL_ADMIN_EMAIL= \
  -e INITIAL_ADMIN_PASSWORD= \
  -e SESSION_DRIVER=array \
  backend ./vendor/bin/phpunit

if grep -q '^INITIAL_ADMIN_EMAIL=.' .env \
  && grep -q '^INITIAL_ADMIN_PASSWORD=.' .env; then
  check "initial admin exists after tests" docker compose exec -T \
    backend php artisan db:seed --class=DatabaseSeeder --force --env=docker
fi

echo
echo "Intentional local vs production differences:"
echo "- HTTP instead of HTTPS and secure cookies"
echo "- Public local storage instead of Supabase Storage"
echo "- Mailpit SMTP instead of a production provider"
echo "- Database PostgreSQL from Docker instead of Supabase PostgreSQL"
echo "- Dockerized Nginx + PHP-FPM approximating Laravel Cloud's managed PHP runtime"
echo "- Vite dev server instead of Vercel static hosting"

exit "$errors"
