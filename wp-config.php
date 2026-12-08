<?php
/**
 * WordPress configuration.
 *
 * All secrets and environment-specific values come from environment
 * variables (see .env.example), so the same code runs locally in Docker
 * and on Google Cloud (Cloud Run / App Engine / Compute Engine).
 */

function gcp_env( $name, $default = '' ) {
	$value = getenv( $name );
	return ( false === $value || '' === $value ) ? $default : $value;
}

// ** Database settings ** //
define( 'DB_NAME', gcp_env( 'WORDPRESS_DB_NAME', 'wordpress' ) );
define( 'DB_USER', gcp_env( 'WORDPRESS_DB_USER', 'wordpress' ) );
define( 'DB_PASSWORD', gcp_env( 'WORDPRESS_DB_PASSWORD', '' ) );
// For Cloud SQL via unix socket use e.g. "localhost:/cloudsql/PROJECT:REGION:INSTANCE".
define( 'DB_HOST', gcp_env( 'WORDPRESS_DB_HOST', 'localhost' ) );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** Authentication keys and salts ** //
define( 'AUTH_KEY',         gcp_env( 'WP_AUTH_KEY' ) );
define( 'SECURE_AUTH_KEY',  gcp_env( 'WP_SECURE_AUTH_KEY' ) );
define( 'LOGGED_IN_KEY',    gcp_env( 'WP_LOGGED_IN_KEY' ) );
define( 'NONCE_KEY',        gcp_env( 'WP_NONCE_KEY' ) );
define( 'AUTH_SALT',        gcp_env( 'WP_AUTH_SALT' ) );
define( 'SECURE_AUTH_SALT', gcp_env( 'WP_SECURE_AUTH_SALT' ) );
define( 'LOGGED_IN_SALT',   gcp_env( 'WP_LOGGED_IN_SALT' ) );
define( 'NONCE_SALT',       gcp_env( 'WP_NONCE_SALT' ) );

$table_prefix = gcp_env( 'WORDPRESS_TABLE_PREFIX', 'wp_' );

// ** URLs ** //
if ( gcp_env( 'WP_HOME' ) ) {
	define( 'WP_HOME', gcp_env( 'WP_HOME' ) );
	define( 'WP_SITEURL', gcp_env( 'WP_HOME' ) );
}

// Behind Google Cloud load balancers / Cloud Run, HTTPS terminates upstream.
if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === $_SERVER['HTTP_X_FORWARDED_PROTO'] ) {
	$_SERVER['HTTPS'] = 'on';
}

define( 'WP_DEBUG', filter_var( gcp_env( 'WP_DEBUG', 'false' ), FILTER_VALIDATE_BOOLEAN ) );
define( 'DISALLOW_FILE_EDIT', true );

// New installs activate this repo's theme automatically.
define( 'WP_DEFAULT_THEME', 'gcloud-simple' );

/* That's all, stop editing! Happy publishing. */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
