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
define( 'DB_NAME', 'testwp' );

/** Database username */
define( 'DB_USER', 'admin' );

/** Database password */
define( 'DB_PASSWORD', 'admin' );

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
define( 'AUTH_KEY',         'n310bF<!x7iMMy<_/$d%=GrKyuTcYJUeJ##@xrOcT$?Snc:J*j4#d(?R>|v-ZkdH' );
define( 'SECURE_AUTH_KEY',  '^BJ:<y:& I+%$3c&r+FeR~K&x@m<2/;]x^4`_VH/6D(6Q,Gi45WaXE.QqX3hj@N=' );
define( 'LOGGED_IN_KEY',    'ow!%~/%KvyHaQ/Gh)%=|[/&Xv(]dm0aEc Ylb)9Ehf`jtjj.n+Dhy0|C!wwAWrMi' );
define( 'NONCE_KEY',        'f?873kI@fmsX<vSi,aM{hqAM!*}]frd35C66Q8Rc(}1|oTsD1)o49!8)_)^/7-fX' );
define( 'AUTH_SALT',        '0%$KZ5DqkL9h~yu2S!<cCr2]D-Nu^?Z->-kV)9}Unq8;uYoR=yF0<uuV%$w#YMwg' );
define( 'SECURE_AUTH_SALT', ']]v:1?*c-Mf:*A+@-Aha&=yrj8]cTH=pdf`<s7jH9>%jEup$W[CJ+%<&2`6K5>Nk' );
define( 'LOGGED_IN_SALT',   '1niy-/U1nw@u(6khBkny~Fr;CMa]|DyRv-pK/4pS+TZ-D>r9|93M]]-?Q5lGVHhd' );
define( 'NONCE_SALT',       '{Gh9;rxcMHu%Dhh5wd3g9^mAlhV/oBL,DJ6$]Cg`P_md/t@Ic?2dT@^bT56h7j=O' );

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
