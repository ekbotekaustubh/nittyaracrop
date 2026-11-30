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
define( 'DB_NAME', 'nittyaracrop' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'Root@1234' );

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
define( 'AUTH_KEY',          'W05%WExm?C`}s}//hWx{,y)@,<Rs$EaQ;g&WF1eY!k%f |_K@4#J<fS@1}!sNK!x' );
define( 'SECURE_AUTH_KEY',   '0@fmASk=sb)W=$$p$L?0sYs<y>zOsA=sgY>7wg$b4dC>lEU!lUTD`o+^5bF~z=^&' );
define( 'LOGGED_IN_KEY',     'nII%Nzh@Q+joGhX*5:q9zo{HHImqIf}r|lM0^zq3cRTFed/2RVO8[d7{?jnd<_Q:' );
define( 'NONCE_KEY',         'BY=G9e)VipWtjH0]--v>8baKU)7Fmy^Y s|@%bLoy9<12OOY#vr4Su8>lT1TH1GE' );
define( 'AUTH_SALT',         'etm D8 4%r_30<h,bFpu;}UJzSCQrBI=X5el<MrM*qHrIk*]l6g0G[Z8L<2]eTnt' );
define( 'SECURE_AUTH_SALT',  'QA|tE3=35e)Qp`(xd3wfxcJC~8^!mlvlg7!jlz=tAjaq]u4Y{4`h1q45mt9Z!!W~' );
define( 'LOGGED_IN_SALT',    'w?<M[wWHLav4!(S;5RkcxH9L[/nl@h>;A0T#;iCOS:PTG+i! I1+)P &KQ(+I)@R' );
define( 'NONCE_SALT',        'n1E}^m=WJi1XEA;K]UjiR^Q9$m:ck8^7crKb(h#7y$[Ce-8_p3^9Wc8<,$8?P<7~' );
define( 'WP_CACHE_KEY_SALT', '9+9`/VrZf%h;0VIH2$xH0BJ[P`3c)a1B?b`%Pn?>lDbsKK^ <IjvgnZJJO>(F>S^' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
