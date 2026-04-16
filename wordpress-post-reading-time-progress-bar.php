<?php
/**
 * Plugin Name: Post Reading Time & Progress Bar
 * Description: Adds a "X min read" badge and a sticky progress bar to your posts.
 * Version: 1.0.0
 * Author: Code Artisan
 * Text Domain: reading-time-progress
 * License: GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define Constants
define( 'RTPB_VERSION', '1.0.0' );
define( 'RTPB_PATH', plugin_dir_path( __FILE__ ) );
define( 'RTPB_URL', plugin_dir_url( __FILE__ ) );

// Load Classes
require_once RTPB_PATH . 'includes/class-reading-time.php';
require_once RTPB_PATH . 'includes/class-settings.php';

/**
 * Initialize the plugin
 */
function rtpb_init() {
	new \ReadingTimeProgress\ReadingTime();
	new \ReadingTimeProgress\Settings();
}
add_action( 'plugins_loaded', 'rtpb_init' );
