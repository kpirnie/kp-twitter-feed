<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// Plugin Activation
register_activation_hook( KPTF_DIRNAME . '/' . KPTF_FILENAME, function( ) {

	// nothing really needed here	
} );

// Plugin De-Activation
register_deactivation_hook( KPTF_DIRNAME . '/' . KPTF_FILENAME, function( ) {

	// dump our CPT
} );

// Plugin Includes
foreach ( scandir( KPTF_PATH . '/work/inc' ) as $filename ) {

    // gather the path
    $path = KPTF_PATH . '/work/inc/' . $filename;
    
    // if what we found is indeed a file
	if ( is_file( $path ) ) {

        // include it
		include_once ( $path );
	}
}

// if this plugin is installed and active
if( in_array( KPTF_DIRNAME . '/' . KPTF_FILENAME, apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {

	// load in our Carbon Fields library
	add_action( 'after_setup_theme', function( ) {

		// only load if it's already non-existent
		if( ! class_exists( 'Carbon_Fields\Carbon_Fields' ) ) {

			// require the autoloader
			require_once( KPTF_PATH . '/vendor/autoload.php' );

			// boot Carbon Fields
			\Carbon_Fields\Carbon_Fields::boot( );

		}

	}, PHP_INT_MAX );

	// fire up the admin
	add_action( 'carbon_fields_register_fields', function( ) {

		// fire up the admin
		$_admin = new KP_TF_Settings( );

		// add our settings page
		$_admin -> kp_tf_init_settings( );

	}, PHP_INT_MAX );

	// hook into the admin head for adding in the shortcode javascript for injecting the button into the editors
	add_action( 'admin_head', function( ) {

		// add in the editor buttons
		$_eb = new KP_TF_Editor( );
		$_eb -> kp_tf_add_editor_buttons( );

	} );

	// fire up the rest
	add_action( 'init', function( ) {

		// add in the shortcode
		$_sc = new KP_TF_Shortcodes( );
		$_sc -> kp_tf_add_shortcodes( );

	}, PHP_INT_MAX );

	// hook into the widgets to add ours
	add_action( 'after_setup_theme', function() {

		// add in the widget
		$_w = new KP_TF_Widgets( );
		$_w -> kp_tf_add_widgets( );

	}, PHP_INT_MAX );

}

// let's get a common method to grab our options with
function get_tf_option( string $_name ) {

	// return the option properly formatted ;)
	return ( get_option( '_kp_tf_' . $_name ) ) ?? null;

}