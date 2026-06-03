#!/usr/bin/env bash
# Install WordPress (first run), activate Feedingback, seed portfolio demo posts.
# Prerequisite: docker compose up -d (from repo root)
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

SERVICE="${WP_SERVICE:-wordpress}"
SITE_URL="${WP_SITE_URL:-http://localhost:8080}"

if ! docker compose ps --status running --services 2>/dev/null | grep -qx "$SERVICE"; then
  echo "Starting Docker stack…"
  docker compose up -d
fi

echo "Waiting for WordPress + database…"
for _ in $(seq 1 60); do
  if docker compose exec -T "$SERVICE" php -r "mysqli_connect(getenv('WORDPRESS_DB_HOST'),getenv('WORDPRESS_DB_USER'),getenv('WORDPRESS_DB_PASSWORD'),getenv('WORDPRESS_DB_NAME'))||exit(1);echo 'ok';" 2>/dev/null | grep -q ok; then
    break
  fi
  sleep 2
done

docker compose exec -T \
  -e SITE_URL="$SITE_URL" \
  "$SERVICE" \
  bash -s << 'INNER'
set -euo pipefail
cd /var/www/html
if [ ! -f wp-cli.phar ]; then
  curl -fsSL -o wp-cli.phar https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
  chmod +x wp-cli.phar
fi
WP=(php wp-cli.phar --allow-root)

if ! "${WP[@]}" core is-installed 2>/dev/null; then
  "${WP[@]}" core install \
    --url="$SITE_URL" \
    --title="Feedingback demo" \
    --admin_user=admin \
    --admin_password=admin \
    --admin_email=admin@example.test
  echo "WordPress installed. Login: admin / admin"
fi

"${WP[@]}" option update blog_public 0 >/dev/null
"${WP[@]}" theme activate feedingback

create_term() {
  local tax="$1" name="$2"
  if ! "${WP[@]}" term list "$tax" --field=name 2>/dev/null | grep -qxF "$name"; then
    "${WP[@]}" term create "$tax" "$name" 2>/dev/null || true
  fi
}
create_term portfolio_category Music
create_term portfolio_category Installation
create_term portfolio_category Collaboration
create_term portfolio_tag Live
create_term portfolio_tag Commission
create_term portfolio_tag Studio

COUNT=$("${WP[@]}" post list --post_type=portfolio --post_status=publish --format=count 2>/dev/null || echo 0)
if [ "${COUNT:-0}" -gt 0 ]; then
  echo "Found $COUNT portfolio post(s) — skipping demo seed (delete posts in WP to re-seed)."
else
  echo "Seeding demo portfolio posts…"
  dlimg() {
    local out="$1" seed="$2"
    curl -fsSL -o "$out" "https://picsum.photos/seed/${seed}/900/620.jpg"
  }
  demo_post() {
    local title="$1" year="$2" cat_slug="$3" tags_csv="$4" seed="$5"
    local id
    id=$("${WP[@]}" post create --post_type=portfolio --post_status=publish --post_title="$title" --porcelain)
    "${WP[@]}" post meta set "$id" _year "$year"
    "${WP[@]}" post meta set "$id" _category "$cat_slug"
    "${WP[@]}" post term set "$id" portfolio_category "$cat_slug"
    IFS=',' read -ra TAGS <<< "$tags_csv"
    if [ "${#TAGS[@]}" -gt 0 ]; then
      "${WP[@]}" post term set "$id" portfolio_tag "${TAGS[@]}"
    fi
    local img="/tmp/fb-demo-$id.jpg"
    dlimg "$img" "$seed"
    local att
    att=$("${WP[@]}" media import "$img" --post_id="$id" --porcelain)
    "${WP[@]}" post meta update "$id" _thumbnail_id "$att"
    rm -f "$img"
  }
  demo_post "Resonant Chamber" 2024 music "Live,Studio" fb1
  demo_post "Glass Lines (installation)" 2023 installation "Commission" fb2
  demo_post "Field Recordings — North" 2022 collaboration "Live,Commission" fb3
  demo_post "Untitled Scores" 2021 music "Studio" fb4
  echo "Demo seed complete."
fi

php /var/www/html/wp-content/themes/feedingback/scripts/seed-biography-page.php
INNER

echo ""
echo "Open: ${SITE_URL}"
echo "Admin: ${SITE_URL}/wp-admin/  (user: admin  password: admin)"
