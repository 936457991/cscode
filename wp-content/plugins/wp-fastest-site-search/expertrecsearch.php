<?php
// IMPORTANT: When updating 'Requires at least', 'Tested up to', or 'Requires PHP', also update these fields in plugin_be/README.txt to keep them consistent.

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * All functions, variables in this file has to be prefixed with expertrec to avoid a name collision
 * as they are on global namespace.
 *
 * All classes are to follow this convention too.  Functions/variables inside the classes are free from this constraint.
 *
 * @link              https://www.expertrec.com/
 * @since             1.0.0
 * @package           Expertrecsearch
 *
 * @wordpress-plugin
 * Plugin Name:       WP Fastest Site Search
 * Plugin URI:        https://blog.expertrec.com/wordpress-search-not-working-how-to-fix/
 * Description:       Expertrec Search enhances your site's search functionality with both <strong>speed</strong> and <strong>reliability</strong>. It effectively <strong>prevents adding any load to your WordPress server</strong> while your users perform searches.
 * Version:           5.4.11
 * Author:            Expertrec
 * Author URI:        https://www.expertrec.com/wordpress-search-plugin/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       expertrecsearch
 * Requires at least: 5.6
 * Tested up to:      6.8
 * Requires PHP:      7.1
 * WC requires at least: 5.0
 * WC tested up to:      8.5
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die( "You can't access this file directly" );
}
require_once __DIR__ . '/vendor/autoload.php';

define( 'EXPERTREC_VERSION', '5.4.11' );
define( 'EXPERTREC_NAME', 'expertrecsearch' );


// Lets define all the string keys that are used with DB.
define( 'EXPERTREC_DB_OPTIONS_KEY', 'expertrec_options' );
define( 'EXPERTREC_DB_OPTIONS_KEY_JSON', 'expertrec_options_RO' );
define( 'EXPERTREC_DB_OPTIONS_KEY_PRODUCT_ATTRIBUTES', 'exp_woocommerce_product_attributes' );
define( 'EXPERTREC_DB_OPTIONS_KEY_META_ATTRIBUTES', 'exp_meta_keys' );
define( 'EXPERTREC_DB_OPTIONS_SELECTED_DOC_TYPES', 'exp_selected_doc_types' );
define( 'EXPERTREC_DB_OPTIONS_LAST_SUCCESSFUL_SYNC', 'exp_last_successful_sync' );
// Sentry constant removed - no longer needed
define( 'EXPERTREC_DB_OPTIONS_INDEX_VARIANTS', 'exp_index_variants' );
define( 'EXPERTREC_DB_OPTIONS_SUBSEQUENT_UPDATES', 'exp_subsequent_updates' );
define( 'EXPERTREC_DB_OPTIONS_INIT', 'exp_init' );
define( 'EXPERTREC_DB_OPTIONS_BRAND_TAXONOMY', 'exp_brand_taxonomy' );
define( 'EXPERTREC_DB_OPTIONS_AI_UI_ENABLED', 'exp_ai_ui_enabled' ); // Controls AI-compatible UI features
define( 'EXPERTREC_DB_OPTIONS_READONLY_MODE', 'exp_readonly_mode' ); // Controls whether update hooks are registered
define( 'EXPERTREC_DB_OPTIONS_LOGGING_ENABLED', 'exp_logging_enabled' ); // Controls whether logging hooks are registered
define( 'EXPERTREC_DB_OPTIONS_API_LOGGING_ENABLED', 'exp_api_logging_enabled' ); // Controls API communication logging
add_option( 'EXPERTREC_MOCK_API' );
// It will be true if general debug is enabled or expertrec_debug is enabled in options.
$expertrec_debug_status = get_option('expertrec_debug', 'off');
define('EXPERTREC_DEBUG_ENABLED', 'on' === $expertrec_debug_status);

if ( 'on' === $expertrec_debug_status ) {
	do_action( 'er/debug', 'In the main file of expertrec' );
	// for satisfying woocommerce lint check error - Empty ELSE statement detected
	1 == 1;
}


/**
 * Register all the hooks related to the public-facing functionality
 * of the plugin.
 * This has to be called only after proper activation and signup.
 *
 * @since    1.0.0
 */
function expertrec_define_public_hooks() {
	do_action( 'er/debug', 'Defining public hooks' );
	require 'public/class-expertrecsearch-public.php';
	require 'includes/class-expertrecsearch-loader.php';

	$plugin_public = new Expertrecsearch_Public( EXPERTREC_NAME, EXPERTREC_VERSION );
	$loader        = new Expertrecsearch_Loader();
	$loader->add_action( 'wp_head', $plugin_public, 'expertrec_js_snippet', 4 );
	$options = get_option( EXPERTREC_DB_OPTIONS_KEY );
			do_action( 'er/debug', 'reading expertrec options as ' . wp_json_encode( $options ) );
	$hook_on_existing_input_box = $options['hook_on_existing_input_box'];
	if ( ! $hook_on_existing_input_box ) {
		$loader->add_filter( 'get_search_form', $plugin_public, 'ci_search_form', 990 );
	}
	$loader->run();
}


if ( ! is_admin() ) {
	$options = get_option( EXPERTREC_DB_OPTIONS_KEY );
	if ( ! $options ) {
		// this happens when activation/account creation is not done.
		return;
	}

	if ( '58c9e0e4-78e5-11ea-baf0-0242ac130002' != $options['site_id'] ) {
		expertrec_define_public_hooks();
	}
	// Now the frontend work is done, return to save time.
	// return;
}


// More DB keys needed for the admin interface.
// variables starting with OPTIONS_ are keys in the options array.
define( 'EXPERTREC_DB_OPTIONS_VERSION_KEY', 'version' );


// Sentry functionality removed - no longer needed

$expertrecPluginPath = plugin_dir_path( __FILE__ );

define( 'EXPERTREC_PLUGIN_DIR_PATH', $expertrecPluginPath );
define( 'EXPERTREC_PLUGIN_ROOT_FILE', __FILE__ );

add_action(
	'before_woocommerce_init',
	function() {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
				'custom_order_tables', // HPOS
				__FILE__,
				true
			);
		}
	}
);

require_once 'includes/class-expertrecsearch.php';
// not sure if these includes are needed.
// this is needed only if active.
		require_once 'hooks/expertrecsearch-rest.php';

$expertrec_search = new Expertrecsearch( __FILE__ );
// sleep(20);
$expertrec_search->run();
