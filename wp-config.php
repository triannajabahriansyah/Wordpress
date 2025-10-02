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
define( 'DB_NAME', 'Wordpress' );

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
define( 'AUTH_KEY',         ':x1A1#7Oo73?3$7pa^ DE^n1bR&qd.0/9N==8;28lf 7Ub{uX~9b+Ox^<riU{FUo' );
define( 'SECURE_AUTH_KEY',  'zntRp-`ZPEJRsDEzbv2RK1 Bv91bKZEoL5~-b_aF_w=29V~ji0Ap#=ib5~_h[3W<' );
define( 'LOGGED_IN_KEY',    '7~F{?R^vGiHGl0y3)?%:;>-bJ>&[Fp={f@S5bIA~SjoDr{J,@}wMYz+,x-OgNYT ' );
define( 'NONCE_KEY',        'y&?+RuCFv3A+6+c,5Ne49gM=;/~>|Z8xB!iwYgHIGNcjn#KtBs4-Q;[_LE%tn5!o' );
define( 'AUTH_SALT',        'A|b(,k=Q$o*-EO<JcS!!B|qnY#9QSS<%ZyU/2/![rQ/;O)Q2b42IZpJ,LO&j2Jef' );
define( 'SECURE_AUTH_SALT', 'S[ )?GBqP$8Z)nMuX=^UlIZDpM|v^3]sTH0xKlX}Aj;Sgx*H#oLVw}J&IVn!&Ucq' );
define( 'LOGGED_IN_SALT',   'ISxc_%nCqCh9H7z&,`UhY}Z}}?#?-L^@y91}*ueum!:?2Rn5P65{#`Zrdba<55+G' );
define( 'NONCE_SALT',       '=ej!M?$1$Qs<[3:P!|jFu,*iOE)QwZAj9~jlV:8B>V,PLHO^&A(066QWya[|>|_7' );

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



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
