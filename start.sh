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

docker compose up -d --build postgres mailpit backend backend-scheduler frontend
docker compose exec -T backend php artisan migrate --force --isolated
docker compose exec -T backend php artisan storage:link --quiet || true
docker compose exec -T backend php artisan db:seed --class=HomepageSeeder

echo "Frontend:  http://localhost:5173"
echo "Backend:   http://localhost:8000"
echo "Admin:     http://localhost:8000/admin"
echo "Mailpit:   http://localhost:8025"
echo "Run ./verify.sh to compare local runtime parity."
