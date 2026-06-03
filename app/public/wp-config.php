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
define( 'AUTH_KEY',          'LT,/>gKAx%r/%An%|9fLg3OkWjS FX-cHSux8&4e/lZezR}E(I!]I%c:>+;Ogibo' );
define( 'SECURE_AUTH_KEY',   'ekscb>l8,QyCs}5|G[F;-Y52YDH=1Y*SJ^PdvGeiF7][4&E<L3&HeL!m,p}3t}ha' );
define( 'LOGGED_IN_KEY',     'SVmh6GUAw7)7CcKPue[>`yh<sCRxie[J@n5iglv.[/WaXnKW9~[7=x@fVstSo%<1' );
define( 'NONCE_KEY',         '.md((&dQ*X@`1Pn!@8#,8t[ewhdFrzXItSLj)NsWxsUYXen3&mY%&vxvhF.j$zEw' );
define( 'AUTH_SALT',         '{+<KWghufYb@M5MWXRS(yF/H`KL*CD3zrb@:iF$Xc(SPB9]{bV,T0VnCBQ;.,@Yi' );
define( 'SECURE_AUTH_SALT',  't@?mr1<@>H4`Uh+KQPkVFZ^NF~Y)?U[pn9vl76)#2dbDMY?lF!*j6pK:4uvtZw!R' );
define( 'LOGGED_IN_SALT',    'U+7z/69{o,=p~gr]hR0B&J.*&0MU,z3twObI&2&wMG&b.wW7jb)i|N*K@{7u<Qq5' );
define( 'NONCE_SALT',        'gu WRC1XPXzaQsS{d)5Uth^X[w?P;y_/9ESF2QNk0CmRh8DdJ3dD=*ey3xj!6N%v' );
define( 'WP_CACHE_KEY_SALT', 'mks3LI2wP*PNm*^wX3UqKDW?(9)Fh#if?^3UMs&{_NND`$o}}JEy8Wxg93yg[Z|3' );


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
