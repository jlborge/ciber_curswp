<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'W]7E<4Z!+T0ebIkUuudbljQ,gNpz8Gega=VWcG)#Z5gyjO@fTfE2(eb_m#:1CX o' );
define( 'SECURE_AUTH_KEY',   '_):xZB4*@zRhzX`62zIM)U.^J8f},8>g]?mM@*=d5Z)WYCXrh{S`?{yD`C>@YC$m' );
define( 'LOGGED_IN_KEY',     ';P3x,E~vsmd}CY<O..PAx`V$[GRGlN5#i:5qIW%3LK},${yd;)E#80lSl9F)FA9Q' );
define( 'NONCE_KEY',         'v+z5aUFE92]ct_JT!7lU#I(s[hYx>UUialbsS=D^f:fiLGhjwMNU`)UwGWaKlHu?' );
define( 'AUTH_SALT',         '49$a(G95{p;#-UZa@O|+yZ9f&5J6rqoXZ=C]JrrbKo10 mKIYk]m! E}kn<wwX1Q' );
define( 'SECURE_AUTH_SALT',  'vt1>n8Mu3^tMR{}f[aSK3yRpj6&x;uTc)4pdXdkIsN`YDC4 0}X~4dl`)PBs2tPX' );
define( 'LOGGED_IN_SALT',    'ri8KDr]tNOwx|D{0~sIH`T)u,<C :vc^Oczr/7RnpSER+AEBn:XDXAg:jc-:v8~ ' );
define( 'NONCE_SALT',        '6RSaTtXNaC9AV<t=MV?2rC.WlC^:Fg%=Y:0x_{[CNa~)=<<>LY9^Aj]PdQIXo9q.' );
define( 'WP_CACHE_KEY_SALT', '4NF^Pc4s+hKdw[}4w(_,[c5s117=3n3)@zM :.hh-tWZ]>A.dS,g:{ mX50j6X~l' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
