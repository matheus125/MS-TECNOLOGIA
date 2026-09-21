#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

"${ROOT_DIR}/prepare-backend.sh"
"${ROOT_DIR}/build-frontend.sh"

cd "${ROOT_DIR}/backend/laravel"
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link || true
php artisan queue:restart || true

echo "Deploy finalizado."
