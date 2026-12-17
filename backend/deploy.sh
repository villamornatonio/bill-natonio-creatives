#!/usr/bin/env bash

set -euo pipefail

echo "This release script is for manual or CI deployments; Laravel Cloud runs its deploy commands directly."

cd "$(dirname "$0")"

php artisan down --render="errors::503" --retry=60 || true

trap 'php artisan up >/dev/null 2>&1 || true' EXIT

composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
php artisan deploy:validate --skip-connectivity
php artisan migrate --force --isolated
php artisan deploy:validate
php artisan event:cache
php artisan view:cache
php artisan storage:link --quiet || true

php artisan up
trap - EXIT
