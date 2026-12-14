#!/usr/bin/env bash
set -euo pipefail

# Ensure wpforms-lite has its vendor dependencies (which are gitignored)
WPFORMS_CHECK="/var/www/html/wp-content/plugins/wpforms-lite/vendor/woocommerce/action-scheduler/action-scheduler.php"
if [ ! -f "$WPFORMS_CHECK" ]; then
    echo "[entrypoint] wpforms-lite vendor files missing, installing wpforms-lite..."
    wp plugin install wpforms-lite --force --skip-plugins --allow-root --path=/var/www/html
fi

# Ensure blocksy-companion has its vendor dependencies (which are gitignored)
BLOCKSY_CHECK="/var/www/html/wp-content/plugins/blocksy-companion/vendor/svg-sanitizer/src/data/TagInterface.php"
if [ ! -f "$BLOCKSY_CHECK" ]; then
    echo "[entrypoint] blocksy-companion vendor files missing, installing blocksy-companion..."
    wp plugin install blocksy-companion --force --skip-plugins --allow-root --path=/var/www/html
fi

exec docker-entrypoint.sh "$@"
