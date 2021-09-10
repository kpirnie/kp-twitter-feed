<?php
/** 
 * Twitter Feed Plugin Common
 * 
 * Sets up the common functionality
 * 
 * @since 7.3
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin's Twitter Feed Puller Plugin
 * 
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// make sure the class doesn't already exist
if( ! class_exists( 'KPTF_Common' ) ) {

    /** 
     * Class KPTF_Common
     * 
     * The common class methods
     * 
     * @since 7.3
     * @access public
     * @author Kevin Pirnie <me@kpirnie.com>
     * @package Kevin's Twitter Feed Puller Plugin
     * 
    */
    class KPTF_Common {

        /** 
         * render_the_feed
         * 
         * The method is responsible for rendering the feed
         * 
         * @since 7.3
         * @access public
         * @static
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @param array $_args The arguments necessary for pulling and rendering the feed
         * 
         * @return string Returns the rendered HTML feed
         * 
        */
        public static function render_the_feed( array $_args = array( ) ) : string {

            // fire up the feed class
            $_feed = new KPTF_Feed_Format( );

            // return the feed from the puller
            return $_feed -> kptf_render_feed( $_args );

        }

        /** 
         * get_feed
         * 
         * The method is responsible for rendering the feed
         * 
         * @since 7.3
         * @access public
         * @static
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @param int $_count The number of items to retrieve
         * @param string $_account The account to pull
         * 
         * @return array Returns an array representing the feed data
         * 
        */
        public static function get_feed( int $_count = 5, string $_account = 'kevin_pirnie' ) : array {

            // fire up the feed class
            $_feed = new KPTF_Feed_Puller( );

            // return the feed from the puller
            return $_feed -> get_the_feed( $_count, $_account );

        }

        /** 
         * api_configured
         * 
         * The method is responsible for checking if the API is configured or not
         * 
         * @since 7.3
         * @access public
         * @static
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @return bool Returns a boolean if the api is configured or not
         * 
        */
        public static function api_configured( ) : bool {

            // get the options
            /*$_api_key = self::get_the_option( 'api_key' );
            $_api_secret = self::get_the_option( 'api_secret' );
            $_access_token = self::get_the_option( 'access_token' );
            $_access_secret = self::get_the_option( 'access_secret' );*/
            $_bearer_token = self::get_the_option( 'bearer_token' );

            // check for an empty string in here, and return the opposition
            //return ! ( in_array( '', array( $_api_key, $_api_secret, $_access_token, $_access_secret ) ) );
            return ! ( in_array( '', array( $_bearer_token ) ) );

        }

        /** 
         * get_the_option
         * 
         * The method is responsible for getting one of our options
         * 
         * @since 7.3
         * @access public
         * @static
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @param string $_name The name of the option to retrieve
         * 
         * @return var Returns the option's value
         * 
        */
        public static function get_the_option( string $_name ) {

            // hold the option we're going to return
            $_opt = get_option( 'kptf-settings' );

            // return the options value
            return ( $_opt['kp_tf_' . $_name] ) ?? null;

        }

        /** 
         * kptf_clear_cache
         * 
         * The method is responsible for attempting to clear the wordpress cache
         * 
         * @since 7.3
         * @access public
         * @static
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @return void This method does not return anything
         * 
        */
        public static function kptf_clear_cache( ) : void {

            // get the current site id
            $_site_id = get_current_blog_id( );

            // first clear wordpress's builtin cache
            wp_cache_flush( );

            // now try to delete the wp object cache
            if( function_exists( 'wp_cache_delete' ) ) {

                // clear the plugin object cache
                wp_cache_delete( 'uninstall_plugins', 'options' );

                // clear the options object cache
                wp_cache_delete( 'alloptions', 'options' );

                // clear the rest of the object cache
                wp_cache_delete( 'notoptions', 'options' );

                // clear the rest of the object cache for the parent site in a multisite install
                wp_cache_delete( $_site_id . '-notoptions', 'site-options' );

                // clear the plugin object cache for the parent site in a multisite install
                wp_cache_delete( $_site_id . '-active_sitewide_plugins', 'site-options' );
            }

            // probably overkill, but let's fire off the rest of the builtin cache flushing mechanisms
            global $wp_object_cache;

            // try to flush the object cache
            $wp_object_cache -> flush( 0 );

            // attempt to clear the opcache
            opcache_reset( );

        }

        /** 
         * kptf_enqueue_uikit
         * 
         * Properly enqueue the UIKit Scipts and Styles
         * Makes sure they are not already enqueue'd first
         * 
         * @since 7.3
         * @access public
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @return void The method does not return anything
         * 
        */
        public function kptf_enqueue_uikit( ) : void {

            // grab the script queue and style queue globals
            global $wp_styles, $wp_scripts;

            // hold a queued flag for the scripts and css
            $_main_enqueued = false;
            $_icon_enqueued = false;
            $_css_enqueued = false;

            // loop the queue'd scripts
            foreach( $wp_scripts -> queue as $script ) {
                
                // hold the script source filename
                $_src = basename( $wp_scripts -> registered[ $script ] -> src );
                
                // if the main script is already enqueued set the flag to true
                if( $_src == 'uikit.min.js' ) {

                    // set the flag to true
                    $_main_enqueued = true;
                }

                // if the icons script is already enqueued set the flag to true
                if( $_src == 'uikit-icons.min.js' ) {

                    // set the flag to true
                    $_icon_enqueued = true;
                }
            }
            
            // loop the queue'd styles
            foreach( $wp_styles -> queue as $style ) {

                // hold the script source filename
                $_src = basename( $wp_styles -> registered[ $style ] -> src );
                
                // if the main script is already enqueued set the flag to true
                if( $_src == 'uikit.min.css' ) {

                    // set the flag to true
                    $_css_enqueued = true;
                }
                
            }

            // if the css is not enqueue'd
            if( ! $_css_enqueued ) {

                // enqueue uikit
                wp_register_style( 'uikit-css', '//cdn.jsdelivr.net/npm/uikit@3.7.2/dist/css/uikit.min.css', array( ), null );
                wp_enqueue_style( 'uikit-css' );

            }

            // if the main script is not enqueue'd
            if( ! $_main_enqueued ) {

                // enqueue uikit
                wp_register_script( 'uikit-js', '//cdn.jsdelivr.net/npm/uikit@3.7.2/dist/js/uikit.min.js', array( ), null );
                wp_enqueue_script( 'uikit-js' );

            }

            // if the icon script is not enqueue'd
            if( ! $_icon_enqueued ) {

                // enqueue uikit icons
                wp_register_script( 'uikit-icon-js', '//cdn.jsdelivr.net/npm/uikit@3.7.2/dist/js/uikit-icons.min.js', array( ), null );
                wp_enqueue_script( 'uikit-icon-js' );

            }

        }

        /** 
         * kp_tf_enqueue_inline
         * 
         * Properly enqueue the inline CSS
         * 
         * @since 7.3
         * @access public
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @return void The method does not return anything
         * 
        */
        public function kp_tf_enqueue_inline( ) : void {

            // get the CSS from the options
            $_css = ( self::get_the_option( 'render_inline_css' ) ) ?? null;

            // make sure there is something in there
            if( $_css ) {

                // register our fake handle for the inline style
                wp_register_style( 'kp_tf_inline_css_handle', false );

                // enqueue it
                wp_enqueue_style( 'kp_tf_inline_css_handle' );

                // now inject the css 
                wp_add_inline_style( 'kp_tf_inline_css_handle', $_css );

            }

        }

    }

}
