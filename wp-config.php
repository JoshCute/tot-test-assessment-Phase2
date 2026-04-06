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
define( 'DB_NAME', 'tot_test_db' );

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
define( 'AUTH_KEY',         'I@~5*,[yQ(36<QQvyx+4[{$.JkA87#qn>o kX3ZO.zUNUw9,)yrv+R(B~xvAF^6U' );
define( 'SECURE_AUTH_KEY',  '_J@LaOC&VlA<+7}W7y(*udNek+O@d|{oq}yG>l=*da2O6 Ra{d`VE`-5^XB|35Hj' );
define( 'LOGGED_IN_KEY',    '0IgSaAd@22#&[@}E`3YC)md5QcVZ S1#p5K4+&:1}!.L^5*_|G=)W>[b>=?qaHcF' );
define( 'NONCE_KEY',        'KH.eTXJ7`,<2MQY>Hw3y=W]4]8;L$_6-`0vx)mztM2u wi/*IICmPY#F@M@%]gGa' );
define( 'AUTH_SALT',        '>f~4(Wq}|#e2FWQrTM27e/S!m1TV77bH`2G*?^(}ZX0~)!{lX!M>!e1[*ZUA$J? ' );
define( 'SECURE_AUTH_SALT', 'xy4pSL[h0 vn@Fws7$PqCsNvS&F6J`G%[e82DTQTLi@m<}C4mllT]mD0Eqco52*1' );
define( 'LOGGED_IN_SALT',   ' _2C@)z?y*!ps(<,w54}RxX+R-hU-Vra)f//T*SIG#9fAwgd-sVQ6}?filr`x#v>' );
define( 'NONCE_SALT',       'i#PciOKhDMgo7`b*OCOob&md/(1Y|(F}RI^^@qV,}{]V#Z!NVk<5 4qeD.^!7m@$' );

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
