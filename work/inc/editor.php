<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_TF_Editor {
	
	// add a shortcode button
	private function kp_tf_add_editor_buttons( ) {

		// only do this during the admin initialization
		add_action( 'admin_init', function( ) {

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
					$_ppath = content_url( ) . '/plugins/kp-twitter-feed/scripts/';
					$plugin_array[ 'kp_tf_mce_button' ] = $_ppath . 'editor.js';
					return $plugin_array;
				} );
				 
			}

		} );
		
	}
	
}