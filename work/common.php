<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// get our plugins path
$_path = dirname( __FILE__, 1 );

// Plugin Activation
register_activation_hook( $_path . '/gyotwit.php', function( ) {

	// nothing really needed here	
} );

// Plugin De-Activation
register_deactivation_hook( $_path . '/gyotwit.php', function( ) {

	// dump our CPT
} );

// Plugin Includes
foreach ( scandir( dirname ( __FILE__ ) . '/inc' ) as $filename ) {

    // gather the path
    $path = dirname( __FILE__ ) . '/inc/' . $filename;
    
    // if what we found is indeed a file
	if ( is_file( $path ) ) {

        // include it
		include_once ( $path );
	}
}

// Fire Us Up
add_action('init', function( ) {

	new class {
		Use KP_TF_Editor, KP_TF_Shortcodes, KP_TF_Settings, KP_TF_Widgets;
		
		public function __construct ( ) {

			// Add our editor buttons
			$this -> kp_tf_add_editor_buttons( );

			// Add our Shortcode
			$this -> kp_tf_add_shortcodes( );

			// Add our Javascripts
			$this -> kp_tf_add_settings( );

			// Add our widget
			$this -> kp_tf_add_widgets( );

		}
		
	};

}, 0);
