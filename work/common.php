<?php
/** 
 * Twitter Feed Plugin Common
 * 
 * Sets up the commonality for the plugin
 * 
 * @since 7.3
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin's Twitter Feed Puller Plugin
 * 
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// Plugin Activation
register_activation_hook( KPTF_DIRNAME . '/' . KPTF_FILENAME, function( $_network ) : void {

	// check the PHP version, and deny if lower than 7.3
	if ( version_compare( PHP_VERSION, '7.3', '<=' ) ) {

		// it is, so throw and error message and exit
		wp_die( __( '<h1>PHP To Low</h1><p>Due to the nature of this plugin, it cannot be run on lower versions of PHP.</p><p>Please contact your hosting provider to upgrade your site to at least version 7.3.</p>' ), 
			__( 'Cannot Activate: PHP To Low' ),
			array(
				'back_link' => true,
			) );

	}

	// check if we tried to network activate this plugin
	if( is_multisite( ) && $_network ) {

		// we did, so... throw an error message and exit
		wp_die( 
			__( '<h1>Cannot Network Activate</h1><p>Due to the nature of this plugin, it cannot be network activated.</p><p>Please go back, and activate inside your subsites.</p>' ), 
			__( 'Cannot Network Activate' ),
			array(
				'back_link' => true,
			) 
		);
	}

} );

// Plugin De-Activation
register_deactivation_hook( KPTF_DIRNAME . '/' . KPTF_FILENAME, function( ) : void {

	// nothing really needed here
	
} );

// setup our autoload
spl_autoload_register( function( $_cls ) : void {

	// reformat the class name to match the file name for inclusion
	$_class = strtolower( str_ireplace( '_', '-', $_cls ) );

	// set the class file path
	$_path = KPTF_PATH . '/work/inc/' . $_class . '.php';

	// if the file exists
	if( is_readable( $_path ) ) {

		// include it once
		include $_path;
	}

} );

// if this plugin is installed and active
if( in_array( KPTF_DIRNAME . '/' . KPTF_FILENAME, apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {

	// include our field framework
	include_once( KPTF_PATH .'/vendor/custom-fields/classes/setup.class.php' );

	// hook into the backend script queue
	add_action( 'admin_enqueue_scripts', function( ) : void {

		// make sure all the media stuff is fired off
		wp_enqueue_media( );

		// enqueue our stylesheet
		wp_enqueue_style( 'kptf_admin_css', plugins_url( 'assets/styles.css', dirname( __FILE__, 1 ) ) );
		
		// enqueue our script
		wp_enqueue_script( 'kptf_admin_js', plugins_url( 'assets/scripts.js', dirname( __FILE__, 1 ) ) );

	}, PHP_INT_MAX );  

	// hook into the frontend script queue
	add_action( 'wp_enqueue_scripts', function( ) {

		// fire up the common class
		$_common = new KPTF_Common( );

		// enqueue uikit if necessary
		$_common -> kptf_enqueue_uikit( );

		// enqueue the inline CSS
		$_common -> kp_tf_enqueue_inline( );

		// clean it up
		unset( $_common );

	}, PHP_INT_MAX );

	// hook into the field framework loaded
	add_action( 'kpf_loaded', function( ) : void {

		// create the settings as well as the menu pages
		$_settings = new KPTF_Settings( );
		$_settings -> kp_tf_settings( );

		// clean it up
		unset( $_settings );

	}, PHP_INT_MAX );

	// widgets

	// hook into the plugins_loaded action
	add_action( 'plugins_loaded', function( ) {

		// configure and build our shorcoder
		$_sc = new KPTF_Shortcoder( );

		// build out shortcoder
		$_sc -> kp_tf_shortcoder( );

		// clean up
		unset( $_sc );

	}, PHP_INT_MAX );

	// hook into the initialization action
	add_action( 'init', function( ) {

		// process our shortcodes for the front-end
		$_sc = new KPTF_Shortcoder( );

		// render the shortcode
		$_sc -> kp_tf_render_shortcode( );

		// clean up
		unset( $_sc );

	}, PHP_INT_MAX );
	
}
