<?php
/**
 * Plugin Name: Grand-XP Core Functionality
 * Plugin URI:  https://grand-experiences.com
 * Description: Site-wide functionality for Grand Experiences: Page Sections admin taxonomy, Quick & Bulk Edit custom fields, Duplicate Post/Page, FareHarbor lazy API & shortcodes, Font Awesome 6 + [fa], LocalBusiness JSON-LD schema, [copyright] / [safe_email] shortcodes, frontend performance optimizations, and Popup Maker dialog accessibility.
 * Version:     1.1.0
 * Author:      Adam Merrifield
 * Author URI:  https://grand-experiences.com
 * License:     GPL-2.0-or-later
 * Text Domain: grand-xp-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GXP_CORE_VERSION', '1.1.0' );
define( 'GXP_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once GXP_CORE_DIR . 'includes/admin-sections.php';
require_once GXP_CORE_DIR . 'includes/quick-bulk-edit.php';
require_once GXP_CORE_DIR . 'includes/duplicate-post.php';
require_once GXP_CORE_DIR . 'includes/fareharbor.php';
require_once GXP_CORE_DIR . 'includes/font-awesome.php';
require_once GXP_CORE_DIR . 'includes/schema.php';
require_once GXP_CORE_DIR . 'includes/shortcodes.php';
require_once GXP_CORE_DIR . 'includes/performance.php';
require_once GXP_CORE_DIR . 'includes/accessibility.php';
