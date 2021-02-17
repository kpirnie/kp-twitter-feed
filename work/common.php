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

	// fire up the admin
	add_action( 'admin_init', function( ) {

		// fire up the admin
		$_admin = new KP_TF_Settings( );

		// add our settings page
		$_admin -> kp_tf_init_settings( );

	}, PHP_INT_MAX );

	// hook into the admin menu
	add_action( 'admin_menu', function( ) {

		// fire up the admin
		$_admin = new KP_TF_Settings( );

		// add in the menu page
		$_admin -> kp_tf_add_menu( );

	}, PHP_INT_MAX );


	// fire up the rest
	add_action( 'init', function( ) {

	}, PHP_INT_MAX );

}

// Fire Us Up
add_action('init', function( ) {

	//new class {
	//	Use KP_TF_Editor, KP_TF_Shortcodes, KP_TF_Settings, KP_TF_Widgets;
		
	//	public function __construct ( ) {

			// Add our editor buttons
	//		$this -> kp_tf_add_editor_buttons( );

			// Add our Shortcode
	//		$this -> kp_tf_add_shortcodes( );

			// Add our Javascripts
	//		$this -> kp_tf_add_settings( );

			// Add our widget
	//		$this -> kp_tf_add_widgets( );

	//	}
		
	//};

}, 0);
