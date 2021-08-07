<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// make sure the class doesn't already exist
if( ! class_exists( 'KPTF_Feed_Format' ) ) {

    // the feed formatter class
    class KPTF_Feed_Format {

        // the actual feed renderer
        public function kptf_render_feed( ) : string {

            // hold the returnable string
            $_ret = '';

            // get the feed
            $_the_feed = KPTF_Common::get_feed( );

            // 

            // get a count of the items returned
            $_tCt = count( $_the_feed );

            // if we have items...
            if( $_tCt > 0 ) {

                // wrap our feed
                $_ret .= '<section class="twitter-feed-block">';

                // loop over the items
                for ( $i = 0; $i < $_tCt; ++ $i ) {

                    // setup some of our variables
                    $name = $_the_feed[$i]['user']['name'];
                    $date = $_the_feed[$i]['created_at'];
                    $text = $_the_feed[$i]['text'];
                    $profile = $_the_feed[$i]['user']['screen_name'];
                    $profimag = ( empty( $_SERVER['HTTPS'] ) ) ? $_the_feed[$i]['user']['profile_image_url'] : $_the_feed[$i]['user']['profile_image_url_https'];
                    
                    // wrap the tweet
                    $_ret .= '<article class="twitter-feed-item">';

                    // start the tweet header
                    $_ret .= '	<div class="twitter-feed-header">';

                    // do we need to show the profile avatar?
                    if( $_show_avatar ) { 
                        $_ret .= '		<div class="twitter-feed-avatar-wrapper">';
                        $_ret .= '			<img class="twitter-feed-avatar" data-avatar="src" alt="' . esc_attr( $name ) . '" src="' . esc_url( $profimag ) . '">';
                        $_ret .= '		</div>';
                    }

                    // do we need to show the profile link?
                    if( $_show_profile ) {
                        $_ret .= '		<div class="twitter-feed-profile-wrapper">';
                        $_ret .= '			<h5 class="twitter-feed-profile" data-user_name="text"><a href="'. esc_url( 'https://twitter.com/' . $profile ) . '" target="_blank">' . $name . '</a></h5>';
                        $_ret .= '		</div>';
                    }

                    // end the tweet header
                    $_ret .= '	</div>';

                    // start the tweet content
                    $_ret .= '	<div class="twitter-feed-content">';

                    // are we processing the feed links?
                    if( $_process_links ) {

                        // yep, process the text 
                        $_ret .= '		' . $this -> format_links( $text ); 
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
                    $_ret .= '			' . $this -> format_the_date( $date );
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
            unset( $_the_feed );

            // return the rendered string html
            return $_ret;

        }

        // format the links in twitter style
        private function format_links( string $_str ) : string {

            // hold our return, defaulted as the original string in case it cannot be processed
            $_ret = $_str;

            // Parse any hyperlinks that may occur
			$_ret = preg_replace( '/(http[s]{0,1}\:\/\/\S{4,})\s{0,}/ims', ' <a href="$1" target="_blank">$1</a> ', $_ret );				
			
			// Parse any profile tags that may occur
			$_ret = preg_replace( '/[@]+([A-Za-z0-9-_]+)/', ' <a href="https://twitter.com/$1" target="_blank">$0</a> ', $_ret );
			
			// Parse any hastags that may occur
			$_ret = preg_replace( '/[#]+([A-Za-z0-9-_]+)/', ' <a href="https://twitter.com/search?q=%23$1&src=hash" target="_blank">$0</a> ', $_ret );

            // return the formatted string
            return $_ret;

        }

        // format the post item date
        private function format_the_date( string $_str ) : string {

            // hold our returnable string, default to the original incase it cannot be processed
            $_ret = $_str;

            // string NOW
			$b = strtotime( "now" );
			
			// string the date/time stamp
			$c = strtotime( $_str );

			// whats the different between the 2?
			$d = $b - $c;

			// hold our minutes
			$minute = 60;

			// hold our hours
			$hour = $minute * 60;

			// hold our days
			$day = $hour * 24;

			// hold our weeks
			$week = $day * 7;

			// if we're numeric and greater than 0...  format the string!
			if( is_numeric( $d ) && $d > 0 ) {
				if( $d < 3 ) $_ret = _( "right now" );
				if( $d < $minute ) $_ret = _( floor( $d ) . " seconds ago" );
				if( $d < $minute * 2 ) $_ret = _( "about 1 minute ago" );
				if( $d < $hour ) $_ret = _( floor( $d / $minute ) . " minutes ago" );
				if( $d < $hour * 2 ) $_ret = _( "about 1 hour ago" );
				if( $d < $day ) $_ret = _( floor( $d / $hour ) . " hours ago" );
				if( $d > $day && $d < $day * 2 ) $_ret = _( "yesterday" );
				if( $d < $day * 365 ) $_ret = _( floor( $d / $day ) . " days ago" );
				$_ret = _( "over a year ago" );
			}

            // return the formatted string
            return $_ret;

        }

    }

}
