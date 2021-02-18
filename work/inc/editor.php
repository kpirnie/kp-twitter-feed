<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

class KP_TF_Editor {
	
	// add a shortcode button
	public function kp_tf_add_editor_buttons( ) {

		// if the user cannot edit posts or pages... exit
		if ( ! current_user_can( 'edit_posts' ) && ! current_user_can( 'edit_pages' ) ) {

			// just return
			return;
		}

		// if we've got an editor
		if ( 'true' == get_user_option( 'rich_editing' ) ) {

			// add the buttons
			add_filter( 'mce_buttons', function( $buttons ) {
				array_push( $buttons, 'separator', 'kp_tf_mce_drop' );
				return $buttons;
			} );

			// add in the javascript for the editor javascript
			add_filter( 'mce_external_plugins', function( $plugin_array ) {
				
				// the path to our script
				$_path = plugin_dir_url( KPTF_PATH . '/' . KPTF_DIRNAME ) . 'assets/';

				// add the javascript to the return array
				$plugin_array[ 'kp_tf_mce_button' ] = $_path . 'editor.js';

				// return the plugin array
				return $plugin_array;
			} );
				
		}
		
	}
	
}