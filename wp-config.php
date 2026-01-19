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
define( 'DB_NAME', 'rohit-wp' );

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
define( 'AUTH_KEY',         ').&mfx;<Yvk=z+Qzc=1|}3.Zk/v7d`i4-0VxQ>h|iHqY#M=>{%6Z67tyN}Th474Z' );
define( 'SECURE_AUTH_KEY',  '_|?xUHx9$y!)P[O`gF)7Lv,#gH+<#b[|wYAC]3b^bPLG(.vt?&/^wZ!3Vn k:8>n' );
define( 'LOGGED_IN_KEY',    'vrp7(Gbu+d MkpNeRpvaFZ#S0Cm2)WUKj7 {Klhq%>Y3aT:Q@&p=g94=pA<TtY*}' );
define( 'NONCE_KEY',        'PB|Q3{`s*Vo&<h#:LE@(BZH+Fq.;OQ$b P0mM+yOd%O#uX-QQ^J;6>/NQ%5u!j$Q' );
define( 'AUTH_SALT',        'A!t7|J;(h78q2h$qXeR{rkp|60yGAuyfP~Z>;:U+^;o%>.4qTUWL+8A7cAA>?u,q' );
define( 'SECURE_AUTH_SALT', '-`DD:mG8~Vc$_bF qdC0:L@[%>!6*KpO9a2`p;Q4m?SFuP_ViR!,yxqHDLuh+(gH' );
define( 'LOGGED_IN_SALT',   's@SNQ}^K:Q8@$E7acI.7dechS=1b@&Q846z],cdq? 2EJ(gr`0V>BO%[,))PaBtY' );
define( 'NONCE_SALT',       '.ls9s 7o}?*~&Wgjzh_|t!xjU=wGJr#RX]YV<&Kq2mrX71L5)F0M_&2!c~^vl4<%' );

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
