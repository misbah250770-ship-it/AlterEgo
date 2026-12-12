#!/usr/bin/env bash
set -euo pipefail

echo "==> Building AlterEgo for production / Wasmer Edge..."
composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build
php artisan view:cache
echo "==> Build complete! Verify public/build exists before running wasmer deploy."
