<?php
/**
 * WordPress Configuration File for CCCM Cluster Somalia Website
 * Domain: https://som-imcccmcluster.com/
 */

// ** MySQL settings - You will need to update these with your hosting provider's details ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'cccm_somalia_db' );

/** MySQL database username */
define( 'DB_USER', 'cccm_db_user' );

/** MySQL database password */
define( 'DB_PASSWORD', 'your_secure_password_here' );

/** MySQL hostname */
define( 'DB_HOST', 'localhost' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication Unique Keys and Salts.
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 */
define( 'AUTH_KEY',         'put your unique phrase here' );
define( 'SECURE_AUTH_KEY',  'put your unique phrase here' );
define( 'LOGGED_IN_KEY',    'put your unique phrase here' );
define( 'NONCE_KEY',        'put your unique phrase here' );
define( 'AUTH_SALT',        'put your unique phrase here' );
define( 'SECURE_AUTH_SALT', 'put your unique phrase here' );
define( 'LOGGED_IN_SALT',   'put your unique phrase here' );
define( 'NONCE_SALT',       'put your unique phrase here' );

/**#@-*/

/**
 * WordPress Database Table prefix.
 */
$table_prefix = 'cccm_';

/**
 * Security Hardening for CCCM Somalia Website
 */
// Disable file editing in WordPress admin
define( 'DISALLOW_FILE_EDIT', true );

// Force SSL/HTTPS
define( 'FORCE_SSL_ADMIN', true );

// Limit login attempts
define( 'WP_LOGIN_ATTEMPTS', 3 );

// Hide WordPress version
remove_action( 'wp_head', 'wp_generator' );

/**
 * WordPress debugging mode.
 * Set to false in production
 */
define( 'WP_DEBUG', false );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );

/**
 * Performance optimizations
 */
define( 'WP_MEMORY_LIMIT', '256M' );
define( 'WP_MAX_MEMORY_LIMIT', '512M' );

// Enable automatic updates for security releases
define( 'WP_AUTO_UPDATE_CORE', 'minor' );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';