<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// make sure the class doesn't already exist
if( ! class_exists( 'KPTF_Common' ) ) {

    // the settings class
    class KPTF_Common {

        // a static function to return the rendered feed
        public static function render_the_feed( array $_args = array( ) ) : string {

            // fire up the feed class
            $_feed = new KPTF_Feed_Format( );

            // return the feed from the puller
            return $_feed -> kptf_render_feed( $_args );

        }

        // a static function to grap our feed
        public static function get_feed( $_count = 5, $_account = 'kevin_pirnie' ) : array {

            // fire up the feed class
            $_feed = new KPTF_Feed_Puller( );

            // return the feed from the puller
            return $_feed -> get_the_feed( $_count, $_account );

        }

        // a static function to make sure the API keys are indeed set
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

        // a static function to encrypt stored keys
        public static function kp_encrypt( ?string $_str ) : string {

            // just a string to generate some keys for
            $_p_key = 'KevinPirnie1975';

            // hold our return
            $_ret = '';

            // make sure the openssl library exists
            if( ! function_exists( 'openssl_encrypt' ) ) {

                // it does not, so all we can really do is base64encode the string
                $_ret = base64_encode( $_str );

            // otherwise
            } else {

                // the encryption method
                $_enc_method = "AES-256-CBC";

                // generate a key based on the _p_key
                $_key = hash( 'sha256', $_p_key );

                // generate an initialization vector based on the _p_key
                $_iv = substr( hash( 'sha256', $_p_key ), 0, 16 );

                // return the base64 encoded version of our encrypted string
                $_ret = base64_encode( openssl_encrypt( $_str, $_enc_method, $_key, 0, $_iv ) );

            }

            // return our string
            return $_ret;

        }

        // a static function to decrypt stored keys
        public static function kp_decrypt( ?string $_str ) : string {

            // just a string to generate some keys for
            $_p_key = 'KevinPirnie1975';

            // hold our return
            $_ret = '';

            // make sure the openssl library exists
            if( ! function_exists( 'openssl_decrypt' ) ) {

                // it does not, so all we can really do is base64decode the string
                $_ret = base64_decode( $_str );

            // otherwise
            } else {

                // the encryption method
                $_enc_method = "AES-256-CBC";

                // generate a key based on the _p_key
                $_key = hash( 'sha256', $_p_key );

                // generate an initialization vector based on the _p_key
                $_iv = substr( hash( 'sha256', $_p_key ), 0, 16 );

                // return the decrypted string
                $_ret = openssl_decrypt( base64_decode( $_str ), $_enc_method, $_key, 0, $_iv );

            }

            // return our stringn
            return $_ret;

        }

        // a static function to get our options
        public static function get_the_option( string $_name ) {

            // hold the option we're going to return
            $_opt = get_option( 'kptf-settings' );

            // return the options value
            return ( $_opt['kp_tf_' . $_name] ) ?? null;

        }

        // a static function to clear site cache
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

        public static function debug( $_what, $_write = false, $_exit = false ) : void {

            if(!$_write) {
                echo '<textarea style="width:100% !important;" rows="20">';
                var_dump($_what);
                echo '</textarea>';
            } else {

                file_put_contents( dirname( KPTF_PATH ) . '/log.txt', $_what );

            }


            if( $_exit ){
                exit;
            }

        }

    }

}
