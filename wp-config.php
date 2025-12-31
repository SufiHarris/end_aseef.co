<?php
define( 'WP_CACHE', true );

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u172892777_wwCox' );

/** Database username */
define( 'DB_USER', 'u172892777_m081i' );

/** Database password */
define( 'DB_PASSWORD', '4n20xrakB3' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '-smspzt;9nt?U2A8P-`L,frXehvJB-41B5e{9!`6R :!X1Ukf4_]eqdZT Wpj~H2' );
define( 'SECURE_AUTH_KEY',   'J&eGD2_ej~8:b,-Z89dGfcKBtWKq[(5u~+(gSZcAA_IN^jtXuk/8xlhF$2xPjb8O' );
define( 'LOGGED_IN_KEY',     '6BW+G|NE~}%Kt:A/a6(unCoylRMF};X,iPeKj>ldN(WhQHGnc4GPN-E-6X1rC>Jo' );
define( 'NONCE_KEY',         'YI`XxVFdPMIdhB:[`9o}}~HA-u7f~LY?+9EfcCQh&me7X]^H;o5GrppF2])wh<r%' );
define( 'AUTH_SALT',         'gI6UJz t7]&p@z1vI5O|HZw^WYI[sXkuEm*DSx-s->7bnd]*>f4mc6sgNdy>=R7,' );
define( 'SECURE_AUTH_SALT',  '2<L5GsVp{<^VCgb}oognRW&0#L<Qea[7Sf?!{b/Ym]$w7GNGvi19eM7PB{B^{R{R' );
define( 'LOGGED_IN_SALT',    '<F,dHx#7^QdlqhFx2#yHut:4:i&PeF^3Xo?/^BvJI,;<d8`L4:2y~zi+tN!ae~ve' );
define( 'NONCE_SALT',        'iwijmCDJ]AR(4hBe$x~uH`w3>^^,MB/wR>#y.9HkbrbA<xj.T(~OC>8M^$,+-w(i' );
define( 'WP_CACHE_KEY_SALT', '3sN=92mw#yVL|8_<aO%lIufO(13,an/g#d<TAGSu&X4PRx7-x{@5WgfrVbgP*e6r' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '769675f78bde2ae9c79bffb6bd3fd3f6' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
