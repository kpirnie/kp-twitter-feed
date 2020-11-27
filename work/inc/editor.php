<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');

trait GYOTWIT_Editor {
	
	// add a shortcode button
	private function gyotwit_add_editor_buttons( ) {
		add_action( 'admin_init', function( ) {
			if ( ! current_user_can( 'edit_posts' ) && ! current_user_can( 'edit_pages' ) ) {
				return;
			}
			if ( 'true' == get_user_option( 'rich_editing' ) ) {
				add_filter( 'mce_buttons', function( $buttons ) {
					array_push( $buttons, 'separator', 'kp_tf_mce_drop' );
					return $buttons;
				} );
				add_filter( 'mce_external_plugins', function( $plugin_array ) {
					$_ppath = content_url() . '/plugins/gyo-twitter/scripts/';
					$plugin_array[ 'kp_tf_mce_button' ] = $_ppath . 'editor.js';
					return $plugin_array;
				} );
				 
			}
		} );
	}
	
}