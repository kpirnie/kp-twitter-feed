<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

class KP_TF_Shortcodes {
	
	// add in the shortcode for the feed
	public function kp_tf_add_shortcodes( ) {

		// pull in our real workers
		include_once( KPTF_PATH . '/work/inc/extra/kp-tf-feed-puller.php' );
		
		// create the shortcode
		add_shortcode ( 'kp_twitter_feed', function ( $atts )  { 

			// our return object
			$_ret = '';

			// setup variables for these
			$_c_key = ( get_tf_option( 'consumer_key' ) ) ?? null;
			$_c_secret = ( get_tf_option( 'consumer_secret' ) ) ?? null;
			$_a_token = ( get_tf_option( 'access_token' ) ) ?? null;
			$_a_key = ( get_tf_option( 'access_secret' ) ) ?? null;

			// if any of them are null, just return since we cannot do anything without them
			if( ! ( $_c_key && $_c_secret && $_a_key && $_a_token ) ) {

				// returning an error message
				return __( '<h2><span class="dashicons dashicons-dismiss"></span> Feed Error</h2><p>The API keys are not configured properly or are incorrect for the feed you are typing to display.  Please contact your website\'s admin.</p>' );
			}

			// setup our shorcode attributes
			$a = shortcode_atts( array(
				'howmany' => 5,
				'account' => null,
				'process_links' => null,
				'show_avatar' => null,
				'show_profile' => null,
			), $atts );
			
			// if we have an argument here
			$_show_profile = filter_var( $a['show_profile'], FILTER_VALIDATE_BOOLEAN);

			// if we have an argument here
			$_show_avatar = filter_var( $a['show_avatar'], FILTER_VALIDATE_BOOLEAN);

			// if we have an argument here
			$_process_links = filter_var( $a['process_links'], FILTER_VALIDATE_BOOLEAN);
		
			// if we have an argument here, otherwise... use mine
			$_profile = ( sanitize_text_field( $a['account'] ) ) ?? 'kevin_pirnie';

			// how many?
			$_post_count = ( sanitize_text_field( $a['howmany'] ) ) ?? 5;

			// setup our class to pull what we'll need
			$_args = array(
				'consumer_key' => $_c_key,
				'consumer_secret' => $_c_secret,
				'access_token' => $_a_token,
				'access_key' => $_a_key,
				'profile' => $_profile,
				'post_count' => $_post_count,
				'cache_period' => ( get_tf_option( 'cache_period' ) ) ?? 7200,
			);

			$_feed = new KP_TF_Twitter( $_args );

			// pull in the feed:
			$_tl = $_feed -> get_the_feed( );

			// render the feed
			$_ret = KP_TF_Feed_Formatter::kp_tf_feed_render( $_tl, $_show_profile, $_show_avatar, $_process_links );

			// return the string
			return $_ret;

		} );

	}

}
