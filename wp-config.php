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
// Localhost
define( 'DB_NAME', 'wp_perfecthomz' );
define( 'DB_USER', '' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );

// dev.digitize
// define( 'DB_NAME', 'digitize_perfecthomz' );
// define( 'DB_USER', 'digitize_perfecthomz' );
// define( 'DB_PASSWORD', '9Z!rT@3lXw%vF8hQ#jY7&kP2' );
// define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',         '2LG>&%;q1AR~dwdap>>,L6ZB!UzZx`Xr jA5jqUmQAv5fCvx9F[@7$nM.j5-`5G<' );
define( 'SECURE_AUTH_KEY',  'f0`s}r7dXGm^- zGkNa4I.N/p?jC%G4b5m|XGoinOnDY2I=c3^|d!>=6B(8RVM(n' );
define( 'LOGGED_IN_KEY',    'Rh8E2*i&MEw#Lp~FM ^$FyF4zQv=Y|]m;;iY4^ :2cE@0|z!YUGi`,5TR22)Hgo.' );
define( 'NONCE_KEY',        '7@%]#W-9@(K~id~hAa0@DpA$u,)Xc7>yfm(d6rf;,skfj@Jjhw*=kR|w?a%HYtQ ' );
define( 'AUTH_SALT',        'xeP{wvq@T>0<}AK:@=pcZ_yGA`U0<73wS&o=Sd&K/J<|=0vO@[qz.{Fg@zFR{)S<' );
define( 'SECURE_AUTH_SALT', 'bRCI7yli2hKWk@d/4u|i~/8`lk{VT`IukING?#J~b@79}+zGott0)?=5M_!fj{IO' );
define( 'LOGGED_IN_SALT',   'f9B!iHnrp80T,FaO9-4XA,JZ!Qkkp$;;KG&I;m|)xb%v/aBnH{Y$50vAIf<bp=BD' );
define( 'NONCE_SALT',       '^=x1@by6@jPJ<ekis!>:9>Z_fdl7#p|jW_vk^hl>:MtWva&,m*$=$Amubt9JssLE' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
define('WP_DEBUG', false);
// define('WP_DEBUG_LOG', true);
// define('WP_DEBUG_DISPLAY', false);


/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
