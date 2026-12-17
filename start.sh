#!/usr/bin/env bash

set -euo pipefail

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_DIR"

if ! command -v docker >/dev/null 2>&1; then
  echo "Docker is required to run the production-parity development environment." >&2
  exit 1
fi

if [ ! -f .env ]; then
  cp .env.example .env
fi

if ! grep -q '^APP_KEY=base64:' .env; then
  APP_KEY="base64:$(openssl rand -base64 32)"
  printf '\nAPP_KEY=%s\n' "$APP_KEY" >> .env
fi

APP_KEY="$(sed -n 's/^APP_KEY=//p' .env | tail -1)"
sed "s|^APP_KEY=$|APP_KEY=$APP_KEY|" backend/local-env.example > backend/.env

INITIAL_ADMIN_NAME="$(sed -n 's/^INITIAL_ADMIN_NAME=//p' .env | tail -1)"
INITIAL_ADMIN_EMAIL="$(sed -n 's/^INITIAL_ADMIN_EMAIL=//p' .env | tail -1)"
INITIAL_ADMIN_PASSWORD="$(sed -n 's/^INITIAL_ADMIN_PASSWORD=//p' .env | tail -1)"

for variable in INITIAL_ADMIN_NAME INITIAL_ADMIN_EMAIL INITIAL_ADMIN_PASSWORD; do
  value="$(sed -n "s/^${variable}=//p" .env | tail -1)"
  if [ -n "$value" ]; then
    printf '\n%s=%s\n' "$variable" "$value" >> backend/.env
  fi
done
cp backend/.env backend/.env.docker

docker compose up -d --build postgres mailpit backend backend-nginx backend-scheduler frontend
docker compose exec -T backend composer install --no-interaction --prefer-dist
docker compose exec -T backend php artisan config:clear
docker compose exec -T backend php artisan migrate --force --isolated
docker compose exec -T backend php artisan storage:link --quiet || true
if [ -n "$INITIAL_ADMIN_EMAIL" ] && [ -n "$INITIAL_ADMIN_PASSWORD" ]; then
  docker compose exec -T backend php artisan db:seed --class=DatabaseSeeder --force --env=docker
else
  docker compose exec -T backend php artisan db:seed --class=HomepageSeeder --force --env=docker
fi
docker compose restart backend backend-scheduler backend-nginx

for attempt in $(seq 1 30); do
  if curl --fail --silent \
    -H 'X-Readiness-Token: local-readiness-token' \
    http://localhost:8000/api/ready >/dev/null; then
    break
  fi

  if [ "$attempt" -eq 30 ]; then
    echo "Backend did not become ready within 30 seconds." >&2
    docker compose logs --tail=80 backend backend-nginx >&2
    exit 1
  fi

  sleep 1
done

echo "Frontend:  http://localhost:5173"
echo "Backend:   http://localhost:8000"
echo "Admin:     http://localhost:8000/admin"
echo "Mailpit:   http://localhost:8025"
echo "Run ./verify.sh to compare local runtime parity."
