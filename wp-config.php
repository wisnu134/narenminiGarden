<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'naureen_mini_garden' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '%_,jY+#C;G!^w*:j6G)&GMwBzhnGlG02nV|IIOW&c>ex`Y_f)f/$uEuHT~aj[]s}' );
define( 'SECURE_AUTH_KEY',  'e| &rfq Az05}At+~*%^i)ZH,zl(IJ.ch^3Cfd- 503I&msE[0m~3}b_d:yvW`B-' );
define( 'LOGGED_IN_KEY',    'VGw^vmi7r^=|L1sm},-`R;Mo%AzI)/yP/4Clg:B)G*ex)W?YTOf&+JSg}lm<|T<2' );
define( 'NONCE_KEY',        '`&?b;h8k]hNQCvZ_43JXa(/[.lyhoYke#2*b5X|c9m^@Vjn;~_mBNV?cw_~BIhhA' );
define( 'AUTH_SALT',        'O>K;/GW/@m#917aZ+<7)t=,HqYrs[vX B~<hlF.k{zYyjyCHGX%gN]._4` ]&Lme' );
define( 'SECURE_AUTH_SALT', '&B,/irwnmBhk/u?3=`bn.M;XM[65F6^mGCo]# A.w3Ms-}Q938W5)$+)]^zJI+nn' );
define( 'LOGGED_IN_SALT',   'UmV(P= jEo#(0u=23%<N*y;z]xaW3/}qqz0{Rq6FbA<moga,.ujLWfj@0ZV]:1WR' );
define( 'NONCE_SALT',       '@-GMr6PQ:w/|$YloGphrsC7!&Rf^u>BomuzheCjj[,VnKw.Bj$`k:saOJ]vC3b+i' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */

// Dynamic Host URL agar bisa dibuka dari HP / Ngrok / Laptop Klien tanpa error CSS & gambar
define('WP_HOME', 'http://wordpress.test');
define('WP_SITEURL', 'http://wordpress.test');




/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';


