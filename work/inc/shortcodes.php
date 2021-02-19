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

			// get a count of the items returned
			$_tCt = count( $_tl );

			// if we have items...
			if( $_tCt > 0 ) {

				// wrap our feed
				$_ret .= '<section class="twitter-feed-block">';

				// loop over the items
				for ( $i = 0; $i < $_tCt; ++ $i ) {

					// setup some of our variables
					$name = $_tl[$i]['user']['name'];
					$date = $_tl[$i]['created_at'];
					$text = $_tl[$i]['text'];
					$profimag = ( empty( $_SERVER['HTTPS'] ) ) ? $_tl[$i]['user']['profile_image_url']: $_tl[$i]['user']['profile_image_url_https'];
					
					// wrap the tweet
					$_ret .= '<article class="twitter-feed-item">';

					// start the tweet header
					$_ret .= '	<div class="twitter-feed-header">';

					// do we need to show the profile avatar?
					if( $_show_avatar ) { 
						$_ret .= '		<div class="twitter-feed-avatar-wrapper">';
						$_ret .= '			<img class="twitter-feed-avatar" data-avatar="src" alt="' . $name . '" src="' . $profimag . '">';
						$_ret .= '		</div>';
					}

					// do we need to show the profile link?
					if( $_show_profile ) {
						$_ret .= '		<div class="twitter-feed-profile-wrapper">';
						$_ret .= '			<h5 class="twitter-feed-profile" data-user_name="text"><a href="https://twitter.com/' . get_tf_option( 'account' ) . '" target="_blank">' . $name . '</a></h5>';
						$_ret .= '		</div>';
					}

					// end the tweet header
					$_ret .= '	</div>';

					// start the tweet content
					$_ret .= '	<div class="twitter-feed-content">';

					// are we processing the feed links?
					if( $_process_links ) {

						// yep, process the text 
						$_ret .= '		' . $_feed -> format_post_text( $text ); 
					} else {

						// nope, just append it
						$_ret .= '		' . $text;
					}					

					// end the tweet content
					$_ret .= '	</div>';
					
					// start the footer
					$_ret .= '	<div class="twitter-feed-footer">';

					// the footer content
					$_ret .= '		<time class="twitter-feed-footer-posted" data-date="text" data-datetime="datetime" datetime="' . $date . '">';
					$_ret .= '			' . $_feed -> format_post_date( $date );
					$_ret .= '		</time>';

					// end the footer
					$_ret .= '	</div>';
										
					// end the tweet wrapper
					$_ret .= '</article>';
					
				}

				// end our wrapper
				$_ret .= '</section>';

			}

			// clean up the return
			unset( $_tl );

			// return the string
			return $_ret;

		} );

	}

}
