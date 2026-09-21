#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "${ROOT_DIR}/backend/laravel"

composer install --no-dev --optimize-autoloader
php artisan key:generate --force

echo "Backend Laravel preparado."
