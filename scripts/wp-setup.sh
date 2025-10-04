#!/usr/bin/env bash
set -Eeuo pipefail

# Helper to run wp within the wpcli service
wp_cli() {
  docker compose run --rm wpcli "$@" --allow-root
}

info() { printf "\n[INFO] %s\n" "$*"; }

# Ensure core files are present (mounted from wordpress container)
info "Checking WordPress files..."
until wp_cli core version >/dev/null 2>&1; do
  sleep 2
  printf "."
done
printf "\n"

# Wait for DB ready
info "Waiting for database..."
until wp_cli db check >/dev/null 2>&1; do
  sleep 3
  printf "."
done
printf "\n"

# Install WP core if needed
if ! wp_cli core is-installed >/dev/null 2>&1; then
  info "Installing WordPress core..."
  wp_cli core install \
    --url="${WORDPRESS_URL}" \
    --title="${WP_TITLE}" \
    --admin_user="${WP_ADMIN_USER}" \
    --admin_password="${WP_ADMIN_PASSWORD}" \
    --admin_email="${WP_ADMIN_EMAIL}" \
    --skip-email
else
  info "WordPress already installed."
fi

# Permalinks
info "Configuring permalinks..."
wp_cli rewrite structure '/%postname%/' --hard
wp_cli rewrite flush --hard

# Install and activate required plugins
info "Installing plugins (WooCommerce, Stripe, Events Calendar, Event Tickets)..."
wp_cli plugin install woocommerce woocommerce-gateway-stripe the-events-calendar event-tickets --activate

# Ensure default theme active
wp_cli theme activate twentytwentyfour || true

# Create WooCommerce pages
info "Creating WooCommerce pages..."
wp_cli eval 'if ( class_exists("WC_Install") ) { WC_Install::create_pages(); echo "OK"; } else { echo "WooCommerce not loaded"; }'

# Create core pages
info "Creating site pages..."
HOME_ID=$(wp_cli post create --post_type=page --post_status=publish --post_title='Home' --post_content='Welcome to our Meditation Studio. Explore classes, events, and register online.' --porcelain || true)
ABOUT_ID=$(wp_cli post create --post_type=page --post_status=publish --post_title='About' --post_content='We teach mindfulness and meditation for all levels.' --porcelain || true)
CLASSES_ID=$(wp_cli post create --post_type=page --post_status=publish --post_title='Meditation Classes' --post_content='Upcoming classes and programs.' --porcelain || true)
EVENTS_PAGE_ID=$(wp_cli post create --post_type=page --post_status=publish --post_title='Events' --post_content='[tribe_events]' --porcelain || true)
CONTACT_ID=$(wp_cli post create --post_type=page --post_status=publish --post_title='Contact' --post_content='Contact us at info@example.com' --porcelain || true)

# Set homepage to Home
if [[ -n "${HOME_ID:-}" ]]; then
  info "Setting homepage to page ID ${HOME_ID}..."
  wp_cli option update show_on_front 'page'
  wp_cli option update page_on_front "${HOME_ID}"
fi

# Create a sample Event
info "Creating a sample event..."
EVENT_ID=$(wp_cli post create \
  --post_type=tribe_events \
  --post_status=publish \
  --post_title='Meditation Workshop' \
  --post_content='Join our 2-hour guided meditation workshop. All levels welcome.' \
  --porcelain || true)

if [[ -n "${EVENT_ID:-}" ]]; then
  wp_cli post meta update "${EVENT_ID}" _EventStartDate '2025-10-10 10:00:00'
  wp_cli post meta update "${EVENT_ID}" _EventEndDate '2025-10-10 12:00:00'
  wp_cli post meta update "${EVENT_ID}" _EventTimezone 'UTC' || true
fi

# Create a WooCommerce product to serve as an event registration
info "Creating a registration product..."
PRODUCT_ID=$(wp_cli post create \
  --post_type=product \
  --post_status=publish \
  --post_title='Meditation Workshop Ticket' \
  --post_content='Admission for one to Meditation Workshop.' \
  --porcelain || true)

if [[ -n "${PRODUCT_ID:-}" ]]; then
  wp_cli post meta update "${PRODUCT_ID}" _regular_price 20
  wp_cli post meta update "${PRODUCT_ID}" _price 20
  wp_cli post meta update "${PRODUCT_ID}" _stock_status instock
  # Set product type to simple
  wp_cli term create product_type simple --slug=simple >/dev/null 2>&1 || true
  wp_cli term set "${PRODUCT_ID}" product_type simple || true
fi

# Create Event Registration page embedding the product
info "Creating Event Registration page..."
if [[ -n "${PRODUCT_ID:-}" ]]; then
  REG_PAGE_ID=$(wp_cli post create --post_type=page --post_status=publish --post_title='Event Registration' --post_content="[product_page id=\"${PRODUCT_ID}\"]" --porcelain || true)
fi

# Configure Stripe (test mode)
info "Configuring Stripe settings in test mode..."
wp_cli eval '
  $pk = getenv("STRIPE_TEST_PK") ?: "";
  $sk = getenv("STRIPE_TEST_SK") ?: "";
  $settings = array(
    "enabled" => "yes",
    "title" => "Credit/Debit Card",
    "description" => "Pay securely via Stripe.",
    "testmode" => "yes",
    "publishable_key" => $pk,
    "secret_key" => $sk,
    "capture" => "yes",
  );
  update_option("woocommerce_stripe_settings", $settings);
  echo "Stripe configured";
'

# Final flush
wp_cli rewrite flush --hard

info "Setup complete! Visit ${WORDPRESS_URL}"
