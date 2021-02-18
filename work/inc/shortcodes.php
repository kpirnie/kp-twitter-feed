<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

class KP_TF_Shortcodes {
	
	// add in the shortcode for the feed
	public function kp_tf_add_shortcodes( ) {

		// pull in our real workers
		foreach ( scandir( KPTF_PATH . '/work/inc/extra' ) as $filename ) {

			// get the filename path
			$path = KPTF_PATH . '/work/inc/extra/' . $filename;

			// if it is a file
			if ( is_file( $path ) ) {

				// include it
				include_once ( $path );
			}
		}
		
		// create the shortcode
		add_shortcode ( 'kp_twitter_feed', function ( $atts )  { 

			// our return object
			$_ret = '';

			// setup our shorcode attributes
			$a = shortcode_atts( array(
				'howmany' => 5,
				'account' => null,
				'process_links' => null,
				'show_avatar' => null,
				'show_profile' => null,
			), $atts );
			
			// if we have an argument here
			if( $a['show_profile'] ) {

				// use it
				$_show_profile = filter_var( $a['show_profile'], FILTER_VALIDATE_BOOLEAN);
			} else {

				// otherwise use the option
				$_show_profile = filter_var( ( get_tf_option( 'show_profile' ) ) ?? true, FILTER_VALIDATE_BOOLEAN);
			}

			// if we have an argument here
			if( $a['show_avatar'] ) {

				// use it
				$_show_avatar = filter_var( $a['show_avatar'], FILTER_VALIDATE_BOOLEAN);
			} else {

				// otherwise use the option
				$_show_avatar = filter_var( ( get_tf_option( 'show_avatar' ) ) ?? true, FILTER_VALIDATE_BOOLEAN);
			}

			// if we have an argument here
			if( $a['process_links'] ) {

				// use it
				$_process_links = filter_var( $a['process_links'], FILTER_VALIDATE_BOOLEAN);
			} else {

				// otherwise use the option
				$_process_links = filter_var( ( get_tf_option( 'kp_tf_process_links' ) ) ?? true, FILTER_VALIDATE_BOOLEAN);
			}

			// if we have an argument here
			if( $a['account'] ) {

				// use it
				$_profile = $a['account'];
			} else {

				// otherwise use the option
				$_profile = get_tf_option( 'account' );
			}

			// setup our class to pull what we'll need
			$_args = array(
				'consumer_key' => ( get_tf_option( 'consumer_key' ) ) ?? null,
				'consumer_secret' => ( get_tf_option( 'consumer_secret' ) ) ?? null,
				'access_token' => ( get_tf_option( 'access_token' ) ) ?? null,
				'access_key' => ( get_tf_option( 'access_secret' ) ) ?? null,
				'profile' => $_profile,
				'post_count' => ( $a['howmany'] ) ?? ( get_tf_option( 'post_count' ) ) ?? 5,
				'cache_period' => ( get_tf_option( 'cache_period' ) ) ?? 7200,
			);

			$_feed = new KP_TF_Twitter( $_args );

			// pull in the feed:
			$_tl = $_feed -> get_the_feed( );

			// get a count of the items returned
			$_tCt = count( $_tl );

			// loop over the items
			for ( $i = 0; $i < $_tCt; ++ $i ) {

				// setup some of our variables
				$name = $_tl[$i]['user']['name'];
				$date = $_tl[$i]['created_at'];
				$text = $_tl[$i]['text'];
				$profimag = ( empty( $_SERVER['HTTPS'] ) ) ? $_tl[$i]['user']['profile_image_url']: $_tl[$i]['user']['profile_image_url_https'];
				
				// build out our return string
				$_ret .= '<div class="twitter-feed twitter-feed-block">';
				$_ret .= '	<div class="twitter-feed-header">';
				$_ret .= '		<div class="unit unit-xs-horizontal">';

				// do we need to show the profile avatar?
				if( $_show_avatar ) { 
					$_ret .= '<div class="unit-left">';
					$_ret .= '	<img class="twitter-feed-avatar twitter-image d-none d-lg-block" data-avatar="src" alt="' . $name . '" src="' . $profimag . '">';
					$_ret .= '</div>';
				}
				$_ret .= '<div class="unit-body">';
				$_ret .= '<div class="twitter-feed-name">';

				// do we need to show the profile link?
				if( $_show_profile ) {
					$_ret .= '<h5 data-user_name="text"><a href="https://twitter.com/' . get_tf_option( 'account' ) . '" target="_blank">' . $name . '</a></h5>';
				}
				$_ret .= '				<time data-date="text" data-datetime="datetime" datetime="' . $date . '">';
				$_ret .= $_feed -> format_post_date( $date );
				$_ret .= '				</time>';
				$_ret .= '			</div>';
				$_ret .= '			<div class="twitter-feed-content" data-tweet="text">';

				// are we processing the feed links?
				if( $_process_links ) {
					$_ret .= $_feed -> format_post_text( $text ); 
				} else {
					$_ret .= $text;
				}
				$_ret .= '			</div>';
				$_ret .= '		</div>';
				$_ret .= '	</div>';
				$_ret .= '</div>';
				$_ret .= '</div>';
				
			}

			// clean up the return
			unset( $_tl );

			// return the string
			return $_ret;

		} );

	}

}
