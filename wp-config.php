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
define( 'DB_NAME', 'kmc_db' );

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
define( 'AUTH_KEY',         'Y@93O FRAgQc|%`(&O_jzmFIe-y+$<)s8jYn6P,q:^~6 #GkG61n(,FAHpLT}W>[' );
define( 'SECURE_AUTH_KEY',  'iUiD`%eGW^sf5yox^dh_iJ~~#aJ!dwq{t<*3?}tmCvGg(2!J%OmG@pbr>1,/QjF;' );
define( 'LOGGED_IN_KEY',    '/!@K(mfPMd`sc]8@zlaF}ifd_]cGQ$o/)ep*)l~b 48*YX,mT#^YO]w,Ja(<V_1]' );
define( 'NONCE_KEY',        'r,r;ExFoc2da7o#O}cW0:0HYw0RVAQ!OZ@UwyCDCC^(=LC}yj/&^  %}!qz~QLer' );
define( 'AUTH_SALT',        'xnF8748v}Hu@V!#x@u6 TmVTxk7;i@s`o7_ZPRB,z ~>|9aB3%~C]fs?jM_#x};h' );
define( 'SECURE_AUTH_SALT', '>Sva:[guhNrHTs9rE.qsgTDJ:b d*nI{*gg2nwSL9a:*GzjwcjJ#_%w$2G!Uf-5w' );
define( 'LOGGED_IN_SALT',   '~L%@>KcCH!(UVcBLx]al)).etP3VxMYP++[Ba)k*LF?T)T]qWBdJ0Jv~U)eYRdby' );
define( 'NONCE_SALT',       '@hJlTW`5.U@,,]bF|Rad9*4-n5A0e(BLu8>v.6Gr[}=@|$k&vTntf?YU6.;?r2jE' );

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
