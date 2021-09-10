<?php
/** 
 * Twitter Feed Format
 * 
 * Sets up the feed rendering format
 * 
 * @since 7.3
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin's Twitter Feed Puller Plugin
 * 
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// make sure the class doesn't already exist
if( ! class_exists( 'KPTF_Feed_Format' ) ) {

    /** 
     * Class KPTF_Feed_Format
     * 
     * The class to format the returned feed
     * 
     * @since 7.3
     * @access public
     * @author Kevin Pirnie <me@kpirnie.com>
     * @package Kevin's Twitter Feed Puller Plugin
     * 
    */
    class KPTF_Feed_Format {

        /** 
         * kptf_render_feed
         * 
         * The method is responsible for rendering the feed
         * 
         * @since 7.3
         * @access public
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @param array $_args The arguments necessary for pulling and rendering the feed
         * 
         * @return string Returns the rendered HTML feed
         * 
        */
        public function kptf_render_feed( array $_args = array( ) ) : string {

            // hold the returnable string
            $_ret = '';

            // ******************************************************************
            // These are the settings/arguments.  
            // If they do not exist in the arguments, first; pull them from settings

            $_account = sanitize_text_field( ( $_args['user_profile'] ) ?? ( KPTF_Common::get_the_option( 'user_profile' ) ) ?? 'kevin_pirnie' );
            $_post_count = intval( ( $_args['post_count'] ) ?? ( KPTF_Common::get_the_option( 'post_count' ) ) ?? 5 ); // int
            $_render_type = intval( ( $_args['render_type'] ) ?? ( KPTF_Common::get_the_option( 'render_type' ) ) ?? 1 ); // int
            $_show_profile = filter_var( ( $_args['render_show_profile'] ) ?? ( KPTF_Common::get_the_option( 'render_show_profile' ) ) ?? true, FILTER_VALIDATE_BOOLEAN ); // bool
            $_show_avatar = filter_var( ( $_args['render_show_avatar'] ) ?? ( KPTF_Common::get_the_option( 'render_show_avatar' ) ) ?? true, FILTER_VALIDATE_BOOLEAN ); // bool
            $_process_links = filter_var( ( $_args['render_process_links'] ) ?? ( KPTF_Common::get_the_option( 'render_process_links' ) ) ?? true, FILTER_VALIDATE_BOOLEAN ); // bool
            $_header_container_class = esc_attr( ( $_args['render_header_container_class'] ) ?? ( KPTF_Common::get_the_option( 'render_header_container_class' ) ) ?? '' ); // string
            $_container_class = esc_attr( ( $_args['render_container_class'] ) ?? ( KPTF_Common::get_the_option( 'render_container_class' ) ) ?? '' ); // string
            $_item_container_class = esc_attr( ( $_args['render_item_container_class'] ) ?? ( KPTF_Common::get_the_option( 'render_item_container_class' ) ) ?? '' ); // string
            $_profile_container_class = esc_attr( ( $_args['render_profile_container_class'] ) ?? ( KPTF_Common::get_the_option( 'render_profile_container_class' ) ) ?? '' ); // string
            $_profile_class = esc_attr( ( $_args['render_profile_class'] ) ?? ( KPTF_Common::get_the_option( 'render_profile_class' ) ) ?? '' ); // string
            $_avatar_container_class = esc_attr( ( $_args['render_avatar_container_class'] ) ?? ( KPTF_Common::get_the_option( 'render_avatar_container_class' ) ) ?? '' ); // string
            $_avatar_class = esc_attr( ( $_args['render_avatar_class'] ) ?? ( KPTF_Common::get_the_option( 'render_avatar_class' ) ) ?? '' ); // string
            $_text_container_class = esc_attr( ( $_args['render_text_container_class'] ) ?? ( KPTF_Common::get_the_option( 'render_text_container_class' ) ) ?? '' ); // string
            $_date_container_class = esc_attr( ( $_args['render_date_container_class'] ) ?? ( KPTF_Common::get_the_option( 'render_date_container_class' ) ) ?? '' ); // string
            $_date_class = esc_attr( ( $_args['render_date_class'] ) ?? ( KPTF_Common::get_the_option( 'render_date_class' ) ) ?? '' ); // string

            // ******************************************************************

            // get the feed
            $_the_feed = KPTF_Common::get_feed( $_post_count, $_account );

            // check and see if the feed is empty
            if( empty( $_the_feed ) ) {

                // it is, so let's return an empty string
                return '';

            }

            // get a count of the items returned
            $_tCt = count( $_the_feed );

            // if this count is higher than the configured ccount
            if( $_tCt >= $_post_count ) {

                // return the configured count
                $_tCt = $_post_count;
            }

            // format the type of list we're rendering
            if( $_render_type == 1 ) {

                // list
                $_parent = 'ul';
                $_child = 'li';

            } else {

                // container
                $_parent = 'section';
                $_child = 'article';

            }

            var_dump($_render_type);

            // wrap our feed, and inject the class from our arguments
            $_ret .= '<' . $_parent . ' class="uk-container ' . $_container_class . '">';

            // loop over the items
            for ( $i = 0; $i < $_tCt; ++ $i ) {

                // setup some of our variables
                $name = $_the_feed[$i]['user']['name'];
                $date = $_the_feed[$i]['created_at'];
                $text = $_the_feed[$i]['text'];
                $profile = $_the_feed[$i]['user']['screen_name'];
                $profimag = ( empty( $_SERVER['HTTPS'] ) ) ? $_the_feed[$i]['user']['profile_image_url'] : $_the_feed[$i]['user']['profile_image_url_https'];
                
                // wrap the tweet
                $_ret .= '<' . $_child . ' class="uk-card ' . $_item_container_class . '">';

                // if the profile and/or avatar are allowed, render a header
                if( $_show_profile || $_show_avatar ) {

                    // start the item header
                    $_ret .= '	<div class="uk-card-header ' . $_header_container_class . '">';
                    $_ret .= '      <div uk-grid>';

                }

                // do we need to show the profile avatar?
                if( $_show_avatar && $_show_profile ) { 
                    $_ret .= '		<div class="uk-width-auto ' . $_avatar_container_class . '">';
                    $_ret .= '			<img class="uk-img ' . $_avatar_class .'" data-src="' . esc_url( $profimag ) . '" data-avatar="src" alt="' . esc_attr( $name ) . '" src="' . esc_url( $profimag ) . '" uk-img />';
                    $_ret .= '		</div>';
                }

                // do we need to show the profile link?
                if( $_show_profile ) {
                    $_ret .= '		<div class="uk-width-expand ' . $_profile_container_class . '">';
                    $_ret .= '			<h3 class="uk-card-title ' . $_profile_class . '" data-user_name="text">';
                    $_ret .= '              <a href="'. esc_url( 'https://twitter.com/' . $profile ) . '" target="_blank">' . $name . '</a>';
                    $_ret .= '          </h3>';
                    $_ret .= '		</div>';
                }

                // if the profile and/or avatar are allowed, render a header
                if( $_show_profile || $_show_avatar ) {

                    // end the tweet header
                    $_ret .= '	    </div>';
                    $_ret .= '	</div>';
                    
                }

                // start the tweet content
                $_ret .= '	<div class="uk-card-body ' . $_text_container_class . '">';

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
                $_ret .= '	<div class="uk-card-footer ' . $_date_container_class . '">';

                // the footer content
                $_ret .= '		<time class="uk-text-meta ' . $_date_class . '" data-date="text" data-datetime="datetime" datetime="' . $date . '">';
                $_ret .= '			' . $this -> format_the_date( $date );
                $_ret .= '		</time>';

                // end the footer
                $_ret .= '	</div>';
                                    
                // end the tweet wrapper
                $_ret .= '</' . $_child . '>';
                    
            }

            // end our wrapper
            $_ret .= '</' . $_parent . '>';

            // clean up the return
            unset( $_the_feed );

            // return the rendered string html
            return $_ret;

        }

        /** 
         * format_links
         * 
         * The method is responsible for formatting twitter based links
         * 
         * @since 7.3
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @param string $_str The string to format
         * 
         * @return string Returns the rendered link
         * 
        */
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

        /** 
         * format_the_date
         * 
         * The method is responsible for formatting twitter based dates
         * 
         * @since 7.3
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @param string $_str The string to format
         * 
         * @return string Returns the formatted date
         * 
        */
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

            // default
            $_ret = _( "over a year ago" );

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
			}

            // return the formatted string
            return $_ret;

        }

    }

}
