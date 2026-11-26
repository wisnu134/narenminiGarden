<?php
/**
 * WordPress configuration - aman untuk di-commit ke GitHub.
 * Password database dan salt TIDAK ada di file ini, tapi di wp-config-secrets.php
 * (file itu masuk .gitignore dan dibuat manual di tiap server).
 */

// Deteksi lingkungan: lokal (Laragon) atau produksi (cPanel)
$is_local = (
	( isset( $_SERVER['HTTP_HOST'] ) && preg_match( '/^(localhost|127\.0\.0\.1|.*\.(test|local))(:\d+)?$/i', $_SERVER['HTTP_HOST'] ) )
	|| ( ! isset( $_SERVER['HTTP_HOST'] ) && PHP_OS_FAMILY === 'Windows' ) // WP-CLI di lokal
);

// Muat rahasia (salt, dan kredensial produksi)
$secrets_file = __DIR__ . '/wp-config-secrets.php';
if ( ! file_exists( $secrets_file ) ) {
	header( 'HTTP/1.1 500 Internal Server Error' );
	die( 'Konfigurasi belum lengkap: wp-config-secrets.php tidak ditemukan.' );
}
require_once $secrets_file;

if ( $is_local ) {
	define( 'DB_NAME', 'naureen_mini_garden' );
	define( 'DB_USER', 'root' );
	define( 'DB_PASSWORD', '' );
} else {
	define( 'DB_NAME', PROD_DB_NAME );
	define( 'DB_USER', PROD_DB_USER );
	define( 'DB_PASSWORD', PROD_DB_PASSWORD );
}

define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', false );

/* Custom values */

// URL situs
if ( ! $is_local && defined( 'PROD_SITE_URL' ) ) {
	// Produksi: pakai domain tetap (lebih aman daripada HTTP_HOST yang bisa dipalsukan)
	define( 'WP_HOME', PROD_SITE_URL );
	define( 'WP_SITEURL', PROD_SITE_URL );
} elseif ( isset( $_SERVER['HTTP_HOST'] ) ) {
	$is_https = ( ! empty( $_SERVER['HTTPS'] ) && $_SERVER['HTTPS'] !== 'off' )
		|| ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https' );
	$protocol = $is_https ? 'https://' : 'http://';
	define( 'WP_HOME', $protocol . $_SERVER['HTTP_HOST'] );
	define( 'WP_SITEURL', $protocol . $_SERVER['HTTP_HOST'] );
} else {
	define( 'WP_HOME', 'http://wordpress.test' );
	define( 'WP_SITEURL', 'http://wordpress.test' );
}

// Matikan editor file dari dashboard (mengurangi risiko jika admin diretas)
define( 'DISALLOW_FILE_EDIT', true );

/* That's all, stop editing! Happy publishing. */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
