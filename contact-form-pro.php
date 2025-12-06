<?php
/**
 * Plugin Name:       Contact Form Pro
 * Description:       A robust contact form plugin using a shortcode and storing submissions as a Custom Post Type.
 * Version:           1.0.0
 * Author:            NazmulShakil
 * Author URI:        https://mywebsite.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       contact-form-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Define Plugin Constants
define( 'CFP_VERSION', '1.0.0' );
define( 'CFP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CFP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Include the necessary plugin files.
 */
function cfp_include_files() {
    require_once CFP_PLUGIN_DIR . 'includes/class-cfp-cpt.php';
    require_once CFP_PLUGIN_DIR . 'includes/class-cfp-shortcode.php';
    require_once CFP_PLUGIN_DIR . 'includes/class-cfp-handler.php';
    require_once CFP_PLUGIN_DIR . 'includes/class-cfp-admin.php';
    require_once CFP_PLUGIN_DIR . 'includes/class-cfp-list-table.php';
    require_once CFP_PLUGIN_DIR . 'includes/class-cfp-export.php';
}
add_action( 'plugins_loaded', 'cfp_include_files' );

/**
 * Initialize the plugin classes.
 */
function cfp_init_plugin() {
    new CFP_CPT();
    new CFP_Shortcode();
    new CFP_Handler();
    if ( is_admin() ) {
        new CFP_Admin();
    }
}
add_action( 'init', 'cfp_init_plugin' );

/**
 * Enqueue frontend styles.
 */
function cfp_enqueue_frontend_styles() {
    wp_enqueue_style(
        'cfp-frontend-style',
        CFP_PLUGIN_URL . 'css/frontend.css',
        array(),
        CFP_VERSION
    );
}
add_action( 'wp_enqueue_scripts', 'cfp_enqueue_frontend_styles' );

/**
 * Enqueue admin styles.
 */
function cfp_enqueue_admin_styles( $hook ) {
    // Only load on our specific admin page.
    if ( 'toplevel_page_cfp-submissions' !== $hook ) {
        return;
    }
    wp_enqueue_style(
        'cfp-admin-style',
        CFP_PLUGIN_URL . 'css/admin.css',
        array(),
        CFP_VERSION
    );
}
add_action( 'admin_enqueue_scripts', 'cfp_enqueue_admin_styles' );

/**
 * Activation Hook: Flush rewrite rules for CPTs.
 */
register_activation_hook( __FILE__, 'cfp_activate' );
function cfp_activate() {
    // Include CPT class to register them before flushing.
    require_once CFP_PLUGIN_DIR . 'includes/class-cfp-cpt.php';
    $cpt = new CFP_CPT();
    $cpt->register_cpts();
    flush_rewrite_rules();
}