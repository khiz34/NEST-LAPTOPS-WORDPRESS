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
define( 'DB_NAME', 'nestlaptopswpdb' );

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
define( 'AUTH_KEY',         'PCoahh/p8*e5,N F&URM~wi&{HN0kBQ=f:C1cW?:/$4oU|I]/L05G80O]@uRJF)S' );
define( 'SECURE_AUTH_KEY',  '|&t%0c}_]7QUi=&6ML&)?z4m,;!*CxSs:7c Chs$:{?cvO6Oq$y?u$2xlvZY8YEZ' );
define( 'LOGGED_IN_KEY',    '.Dq-<tEm+ 3~}=k[d9~fW7`U)1l(R#pU&SuqEJu7u^IE6A~6G/X>dax-)t.73#Af' );
define( 'NONCE_KEY',        'tEpw`|9=v]c&T{o#8-Ym7E{Bk?@t+c3`02He2n:E4?0EFJ$-r3EUaiXmNWses{D7' );
define( 'AUTH_SALT',        'N}BcvPG!sJItyL[I1C>8>6Je[~:@zUO%eLb+QbmKNDI~G>]z4GEsUaxr id53RIR' );
define( 'SECURE_AUTH_SALT', ';hRsZF(8J<o=C(76$$+n^KTX@,{ok#KyXVN0{h,#MEsBP#F1$SNkg|-d}lsaO:~$' );
define( 'LOGGED_IN_SALT',   '1NuaS0X9w=xk];S4__?[~>i%l3*|I&w3dWw04o@OTx~)~B xn)V/seTfoaOjJ{<>' );
define( 'NONCE_SALT',       'EGffOxBNSydy =yG}H]9-LCnY<h|oFlD5c66Po1f)2!1775{<{2jYCnc]~U c3.0' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'nestlap143_';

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
