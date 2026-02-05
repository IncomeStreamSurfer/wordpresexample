#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

run_wp() {
  wp "$@" --allow-root
}

if [ ! -f wp-config.php ]; then
  echo "Creating wp-config.php..."
  run_wp config create \
    --dbname="${WORDPRESS_DB_NAME:-wordpress}" \
    --dbuser="${WORDPRESS_DB_USER:-wordpress}" \
    --dbpass="${WORDPRESS_DB_PASSWORD:-wordpress}" \
    --dbhost="${WORDPRESS_DB_HOST:-db:3306}" \
    --skip-check
fi

echo "Waiting for database..."
until php -r '
$host = getenv("WORDPRESS_DB_HOST") ?: "db:3306";
[$db_host, $db_port] = array_pad(explode(":", $host, 2), 2, "3306");
$db_user = getenv("WORDPRESS_DB_USER") ?: "wordpress";
$db_pass = getenv("WORDPRESS_DB_PASSWORD") ?: "wordpress";
$db_name = getenv("WORDPRESS_DB_NAME") ?: "wordpress";
$mysqli = @new mysqli($db_host, $db_user, $db_pass, $db_name, (int) $db_port);
if ($mysqli->connect_error) {
    exit(1);
}
$mysqli->close();
' >/dev/null 2>&1; do
  sleep 3
done

echo "Database is ready."

if ! run_wp core is-installed >/dev/null 2>&1; then
  echo "Installing WordPress..."
  run_wp core install \
    --url="${WP_URL:-http://localhost:8090}" \
    --title="${WP_TITLE:-Irish Tradespeople Ireland}" \
    --admin_user="${WP_ADMIN_USER:-admin}" \
    --admin_password="${WP_ADMIN_PASSWORD:-admin}" \
    --admin_email="${WP_ADMIN_EMAIL:-admin@irishtrades.ie}" \
    --skip-email
else
  echo "WordPress already installed."
fi

echo "Applying site configuration..."
run_wp option update blogdescription "Trusted Irish tradespeople for homes and businesses across Ireland"
run_wp option update timezone_string "Europe/Dublin"
run_wp option update date_format "j F Y"
run_wp option update time_format "H:i"
run_wp option update permalink_structure "/%postname%/"
run_wp rewrite structure "/%postname%/" --hard

run_wp theme activate irishtrades-pro
run_wp plugin activate irishtrades-suite

# Force a content refresh so updates to the site map/page architecture are applied.
run_wp eval "do_action('irishtrades_seed_now');"
run_wp rewrite flush --hard

echo "Bootstrap complete."
