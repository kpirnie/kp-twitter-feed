<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// utilize Carbon Fields
use Carbon_Fields\Container;
use Carbon_Fields\Field;

class KP_TF_Settings {

	public function kp_tf_init_settings( ) : void {

		// fire up the admin menu page
		$this -> kp_tf_add_menu( );

		// hook into the current screen and change the settings button
        add_action( 'current_screen', function( ) { 

            // get the current screen
            global $current_screen;

			// if we're on the settings page for this, change the button and implement some css
			if( $current_screen -> base == 'toplevel_page_kp_tf_settings' ) {

				// change the save button content
				add_action( 'admin_footer', function( ) {

					// utilize jquery to replace the text in the button
					echo '<script type="text/javascript">jQuery(".button-large").val("Update Your Settings");</script><style type="text/css">.kptf-half-field {width:50% !important; flex:none !important;}.kptf-third-field {width:33% !important; flex:none !important;}</style>';
				} );

			}

			// if we're on the doc page
			if( $current_screen -> base == 'twitter-feed_page_kp_tf_doc' ) {

				// remove the button meta box, and make the page full width
				add_action( 'admin_footer', function( ) {

					// utilize jquery to replace the text in the button
					echo '<script type="text/javascript">jQuery("#postbox-container-1").remove( );</script><style type="text/css">#poststuff #post-body.columns-2 {margin-right:0 !important;}</style>';
				} );
			}

		} );

	}
	
	// add a link to the settings menu page
	private function kp_tf_add_menu( ) : void {

		$_parent = Container::make( 'theme_options', __( 'Twitter Feed Settings' ) )
            -> set_page_menu_title( __( 'Twitter Feed' ) )
            -> set_page_file( 'kp_tf_settings' )
            -> set_icon( 'dashicons-twitter' )
            -> where( 'current_user_role', 'IN', array( 'administrator', 'super-admin' ) )
            -> add_fields( $this -> kp_tf_the_settings( ) );

		Container::make( 'theme_options', __( 'Documentation' ) )
			-> set_page_file( 'kp_tf_doc' )
			-> set_page_parent( $_parent )
			-> add_fields( array(
				Field::make( 'html', 'kp_tf_help', __( 'Information' ) )
					-> set_html( $this -> kp_tf_doc( ) ), 
			) 
		);

	}
	
	// initialize and create our settings
	private function kp_tf_the_settings( ) : array {

		// return the array of our settings fields
		return array(

			// consumer key field
			Field::make( 'text', 'kp_tf_consumer_key', __( 'Consumer Key' ) )
				-> set_autoload( true )
				-> set_required( true )
				-> set_classes( 'kptf-half-field' )
				-> set_attributes( array( 'type' => 'password' ) ),
			
			// consumer secret
			Field::make( 'text', 'kp_tf_consumer_secret', __( 'Consumer Secret' ) )
				-> set_autoload( true )
				-> set_required( true )
				-> set_classes( 'kptf-half-field' )
				-> set_attributes( array( 'type' => 'password' ) ),

			// access token
			Field::make( 'text', 'kp_tf_access_token', __( 'Access Token' ) )
				-> set_autoload( true )
				-> set_required( true )
				-> set_classes( 'kptf-half-field' )
				-> set_attributes( array( 'type' => 'password' ) ),

			// access secret
			Field::make( 'text', 'kp_tf_access_secret', __( 'Access Secret' ) )
				-> set_autoload( true )
				-> set_required( true )
				-> set_classes( 'kptf-half-field' )
				-> set_attributes( array( 'type' => 'password' ) ),

			// how long should it cache for?
			Field::make( 'text', 'kp_tf_cache_period', __( 'How long should we cache the feed for?' ) )
				-> set_autoload( true )
				-> set_attributes( array( 'type' => 'number' ) )
				-> set_default_value( 7200 )
				-> help_text( __( 'In seconds. 0 turns off the caching.' ) ),

		);

	}

	// bring in the help doc
	private function kp_tf_doc( ) : string {

		// return the contents of the doc file
		return file_get_contents( KPTF_PATH . '/work/doc.php' );

	}
	
	
}