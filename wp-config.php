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
define( 'DB_USER', 'subhona' );

/** Database password */
define( 'DB_PASSWORD', 'password567@' );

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
define( 'AUTH_KEY',         'T3>c6C}nJH7 8$1PHwb8eXTO &xdCK~c Qned)ObDkr]4b>Q^m([K,s<I-BC:bAv' );
define( 'SECURE_AUTH_KEY',  '.Pq+<b+Bp15E,SQnI<]C:=JYr2J@L_(S~JDT1va=iXF8$INz8`B AvC`4z8eOfFS' );
define( 'LOGGED_IN_KEY',    '@Us#2oS_ |}nb8+8]K+Eo|]Q?yoh=*5#5^Et-VZp.UVq2xXRxX7%l=^)aC%W;2);' );
define( 'NONCE_KEY',        '0u]0gSEaBO+B~K8zMt4:KwFsMIs+!asM(;1-Ttk[!gkb3>I Q,)w[CoaJfY=68cE' );
define( 'AUTH_SALT',        'V0(K@NyT{Xv:>p^n4ARvUx_$Sc4eBN}Ug2kc|MAX,=wK7j6{|8[(*;F#w4V!Y`W.' );
define( 'SECURE_AUTH_SALT', '-eA*y;=KT~dP)3kmBwr~c#{@D=O_*,(%H7?bn4+1nLi8e(8v}y-V`0-+O4;Bh[+t' );
define( 'LOGGED_IN_SALT',   '=D]1c;]]CH ?~0P9|s SFLT#~hyQThpDb{y&(/#_`ZDlfV 9&M(C9kFg_;x#Z8yU' );
define( 'NONCE_SALT',       'vF_BqwO{zizha {lQN{r>r}8jR<T9rg^1^B#!3m.@ ^ HTIPo<b0?W.4}o1mh0I_' );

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
