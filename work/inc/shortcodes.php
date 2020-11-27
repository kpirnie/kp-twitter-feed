<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_TF_Shortcodes {
	
	// add in the shortcode for the feed
	private function kp_tf_add_shortcodes( ) {

		// pull in our real workers
		foreach ( scandir( dirname ( __FILE__ ) . '/extra' ) as $filename ) {
			$path = dirname( __FILE__ ) . '/extra/' . $filename;
			if ( is_file( $path ) ) {
				include_once ( $path );
			}
		}
		
		// setup our options, to pass to our worker classes
		$_opts = get_option( 'kp_tf_option_name' );

		// create the shortcode
		add_shortcode ( 'kp_twitter_feed', function ( $atts ) use ( $_opts )  { 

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
			
			// let's gather up and set some attributes
			if( $a['show_profile'] ) {
				$_show_profile = filter_var( $a['show_profile'], FILTER_VALIDATE_BOOLEAN);
			} else {
				$_show_profile = filter_var( ( $_opts['kp_tf_show_profile'] ) ?? true, FILTER_VALIDATE_BOOLEAN);
			}
			if( $a['show_avatar'] ) {
				$_show_avatar = filter_var( $a['show_avatar'], FILTER_VALIDATE_BOOLEAN);
			} else {
				$_show_avatar = filter_var( ( $_opts['kp_tf_show_avatar'] ) ?? true, FILTER_VALIDATE_BOOLEAN);
			}
			if( $a['process_links'] ) {
				$_process_links = filter_var( $a['process_links'], FILTER_VALIDATE_BOOLEAN);
			} else {
				$_process_links = filter_var( ( $_opts['kp_tf_process_links'] ) ?? true, FILTER_VALIDATE_BOOLEAN);
			}

			// setup our class to pull what we'll need
			$_args = array(
				'consumer_key' => ( $_opts['kp_tf_consumer_key'] ) ?? null,
				'consumer_secret' => ( $_opts['kp_tf_consumer_secret'] ) ?? null,
				'access_token' => ( $_opts['kp_tf_access_token'] ) ?? null,
				'access_key' => ( $_opts['kp_tf_access_secret'] ) ?? null,
				'profile' => ( $a['account'] ) ?? ( $_opts['kp_tf_account'] ) ?? 'kevin_pirnie',
				'post_count' => ( $a['howmany'] ) ?? ( $_opts['kp_tf_post_count'] ) ?? 5,
				'should_cache' => ( $_opts['kp_tf_cache_feed'] ) ?? true,
				'cache_period' => ( $_opts['kp_tf_cache_period'] ) ?? 7200,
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
				if( $_show_avatar ) { 
					$_ret .= '<div class="unit-left">';
					$_ret .= '	<img class="twitter-feed-avatar twitter-image d-none d-lg-block" data-avatar="src" alt="' . $name . '" src="' . $profimag . '">';
					$_ret .= '</div>';
				}
				$_ret .= '<div class="unit-body">';
				$_ret .= '<div class="twitter-feed-name">';
				if( $_show_profile ) {
					$_ret .= '<h5 data-user_name="text"><a href="https://twitter.com/' . $_opts['kp_tf_account'] . '" target="_blank">' . $name . '</a></h5>';
				}
				$_ret .= '				<time data-date="text" data-datetime="datetime" datetime="' . $date . '">';
				$_ret .= $_feed -> format_post_date( $date );
				$_ret .= '				</time>';
				$_ret .= '			</div>';
				$_ret .= '			<div class="twitter-feed-content" data-tweet="text">';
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
