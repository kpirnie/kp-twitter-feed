<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');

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
	$path = dirname( __FILE__ ) . '/inc/' . $filename;
	if ( is_file( $path ) ) {
		include_once ( $path );
	}
}

// Fire Us Up
add_action('init', function( ) {
	new class {
		Use GYOTWIT_Editor, GYOTWIT_Shortcodes, GYOTWIT_Settings, GYOTWIT_Widgets;
		
		public function __construct ( ) {
			// Add our editor buttons
			$this -> gyotwit_add_editor_buttons( );
			// Add our Shortcode
			$this -> gyotwit_add_shortcodes( );
			// Add our Javascripts
			$this -> gyotwit_add_settings( );
			// Add our widget
			$this -> gyotwit_add_widgets( );
		}
		
	};
}, 0);
