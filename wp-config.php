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
define( 'DB_NAME', 'mywebsite_db' );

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
define( 'AUTH_KEY',         ',{*[y!_[yCQK5>zshf*+@pAb)-h>b.$F4l>5oy[nIZ<Yi@+x~e@*4O~2Yv#v.YmB' );
define( 'SECURE_AUTH_KEY',  '};#LECO|Cpfg1XR96%F&609CC2ZT2JxDo@&w=^O9``U>42(Z<>I/es,+Rk&Ie0.-' );
define( 'LOGGED_IN_KEY',    '.q+gp&j0W)[B%g,>CV;YM$ZAx!Yg`Rbc3!X~.5[!OQ.({Hlc`yc[)-m[xG{4RN4%' );
define( 'NONCE_KEY',        '*hM%69l($-<Ao(M_LbuPeq!JKF]XuNr]$^ew{EL$vb*~<g^,!H9:AJbmq2g_yE~U' );
define( 'AUTH_SALT',        'v+w1D,kVh9b&U)>FtYT?2A=tL x~g2$wtcgo453iZ=N@3yD];)Npcx0e MN7_CVU' );
define( 'SECURE_AUTH_SALT', '`v?bv|=i33Y.n_P&uNWak!Jo78DFgH%&;Axb`0 J|S!Ta Dm$|f# 2/V9iu,hX3j' );
define( 'LOGGED_IN_SALT',   'RW%p/~=8_x#D>JvtfDpU5?%C `#l<(,]MfqMuy|<{Yg2Uc?~w;G;].[]3RycaXok' );
define( 'NONCE_SALT',       '>TTIy7X<eV`|IF^MI[u@57[Y>YZKQTNa%VMkiVo~cl.bz*[f`-?*!Y/[omYrBQ%C' );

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
