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
define( 'DB_NAME', 'alumni_db' );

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
define( 'AUTH_KEY',         'cB$yK%r6%qGu|mqLiv5j!G}>:L 09@#%1QzP[r|voJnGaZK?YlON36B.%{O8q1Kl' );
define( 'SECURE_AUTH_KEY',  '}Rx19nhi8?Sh^U6yI_A?%Zo&%0pl@2}aA+taNd{</;Ex8edMi9q^[1L`D1*{a&TK' );
define( 'LOGGED_IN_KEY',    ')]u=8PA *(bI,MU;!qPBA:eL!s eisL&4l[g$W5b2_w_UJLUZ:j@FgYT__!A5MF=' );
define( 'NONCE_KEY',        'MTNx!wLsByD@kGv@DH9d5y-eVqvE*w`=sPAO6%eX<C#vkvh 7U${%Zt;4R*[^j!m' );
define( 'AUTH_SALT',        '&NXc?ZWQ@9K5_ZUpPcpw# P7IyhWETcc}!-eT~.jsNY29v=A=P~gmiH:|P:f5X :' );
define( 'SECURE_AUTH_SALT', 'IXA[k4F}qq={1$}l[1-D<W%>YDW[gH^91s7<nnI#EG2#:M/2Lw8)/ #a%?tkZ4QJ' );
define( 'LOGGED_IN_SALT',   'WVCVIU-u)f_+mWk<]&RVgqlL?^%Y.TyPBf1{wz4~3rcbDUP8;K7.mx$:b)@WJz~?' );
define( 'NONCE_SALT',       'tA6A,7X86hHG/|F(:MWp(AK#7~Mx4R^FahZ#%mUJ EJKrnXTJ4fRSoH].SN*)Ll_' );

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
