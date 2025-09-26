<?php
/* Multisite */
define('DOMAIN_CURRENT_SITE', 'localhost');
define('PATH_CURRENT_SITE', '/vivaioelectric/');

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
define( 'DB_NAME', 'vivaparking_com_vivaioelectric' );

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
define( 'AUTH_KEY',         'K7,W4~cF25N^u0r%$ zazxBe<1x(dP,g%]hs>Vn`PYev]GARej=(#eJUMw`7)_O)' );
define( 'SECURE_AUTH_KEY',  ',Kzsi&8 ZVhSgURC-6U-*8;MaxPR@@.VIQDPn6F}xZAp<?Z[6}dR?y~9A*p;QQ18' );
define( 'LOGGED_IN_KEY',    'E0oOz_A+ CJrpVsN,eC+yuWzG=K&t^r`$}I[}!=m>s_HBM-zXk5Y(|E-6o!b7(`r' );
define( 'NONCE_KEY',        '..=@18:nNZ<!:u+4y`B,ZEBo~ :MeYm,@zc!6z_d_{2Y<HO_BqH}5#Qu0wd}&e(8' );
define( 'AUTH_SALT',        '` ,4y(s8rU_F*[b;g]$Fq]o[gB>h}Jfl%4a/^/Eo^KC],Ex0hi$p.=_g0!djy;?[' );
define( 'SECURE_AUTH_SALT', 'RXmh]W3[,=*__^q..?3CsanyyU)r,xywWL IDZT.9;!AJRJ]g(qj>wvJ8v5nhWtF' );
define( 'LOGGED_IN_SALT',   'cz/D#l8y`-H)_YL1FJscr6m1--39/[x4Usx8,}cHn+I^JZ}@#c;4UF%cp!x$5ia^' );
define( 'NONCE_SALT',       'z$*|Qf%V:p+XIdJX$H]@.0O6rcZyv*ckRYa,ihGa8dR1`={QPZfua.,a5o^ 4Y4f' );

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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
