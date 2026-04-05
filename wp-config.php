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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wordpress' );

/** Database password */
define( 'DB_PASSWORD', 'B0b1sc001' );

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
define( 'AUTH_KEY',         'sIJWEo/.k,|eX[2#X|t#7io| B2-ByREBEQo.yc%aC_:J~=L/|nF!FQABmLpiY8U' );
define( 'SECURE_AUTH_KEY',  'fb+I,>C.E<XgGoT3De`89@i:)_LZ;m5}x+;bV>UW`C#U06fH|Cv+1gE^<J`0rRs0' );
define( 'LOGGED_IN_KEY',    'aYE#U%2;jhJT|KHR]E&</w</YV&<T;PQ%T,dQ]1@gQRrYe*-w|!B4oK$xQS|L|jw' );
define( 'NONCE_KEY',        '_!*sx(W-tPtIovwE+V{IA5@eAqa-vKqx .a<!J]>bHLbH#Pky[ax<{Bee$+4Zg#!' );
define( 'AUTH_SALT',        ';TvJ1jOh$Cif}7j8b+4WXHOl<?$P2f4^Rf]P@S0}r 2pXg?c#+HJ`Hi+S}5J^Ws-' );
define( 'SECURE_AUTH_SALT', '%m6N|+C+a>]B+TjI]`_x.xhxJ i/p{le3}U!RBGxV.AY&.R]2H|(W>|4L++Wk^5-' );
define( 'LOGGED_IN_SALT',   '!AMa5T821>X4. 89u6*D5,u3gm].y0|Zo4h8bX%0U2U`O!X(8ggW``R?q9|-B)84' );
define( 'NONCE_SALT',       '<gb0e/ri8k!9TOXr3a0H5c||kVH/masnsO[%u}2~_+1Wn|3ggwp@!6*xv|Kjb,E3' );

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
