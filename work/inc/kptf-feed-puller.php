<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// make sure the class doesn't already exist
if( ! class_exists( 'KPTF_Feed_Puller' ) ) {

    // the settings class
    class KPTF_Feed_Puller {

        // Let's setup our internal properties
        private string $_endpoint;
        /*private ?string $_api_key;
        private ?string $_api_secret;
        private ?string $_access_token;
        private ?string $_access_secret;*/
        private ?string $_user_profile;
        private ?string $_bearer_token;
        private int $_post_count;
        private int $_cache_length;

        // fire up the class
        public function __construct( $_args = array( ) ) {

            // set the endpoint
            $this -> _endpoint = 'https://api.twitter.com/1.1/statuses/user_timeline.json';

            /*
            // get the api key
            $this -> _api_key = ( KPTF_Common::get_the_option( 'api_key' ) ) ?? null;
            
            // get the api secret
            $this -> _api_secret = ( KPTF_Common::get_the_option( 'api_secret' ) ) ?? null;
            
            // get the access token
            $this -> _access_token = ( KPTF_Common::get_the_option( 'access_token' ) ) ?? null;
            
            // get the access secret
            $this -> _access_secret = ( KPTF_Common::get_the_option( 'access_secret' ) ) ?? null;
            */

            // get the bearer token
            $this -> _bearer_token = ( KPTF_Common::get_the_option( 'bearer_token' ) ) ?? null;

            // get the user profile, default to mine
            $this -> _user_profile = ( KPTF_Common::get_the_option( 'user_profile' ) ) ?? 'kevin_pirnie';
            
            // get the cache length, default to 3600
            $this -> _cache_length = ( KPTF_Common::get_the_option( 'cache_length' ) ) ?? 3600;

            // get the number of items to return, default to 5
            $this -> _post_count = ( KPTF_Common::get_the_option( 'post_count' ) ) ?? 5;

        }

        // pull our feed
        public function get_the_feed( ) : array {

            // make sure we are properly configured
            if( ! KPTF_Common::api_configured( ) ) {

                // whoops, we aren't, just dump out of it
                return array( );

            }

            // make sure we are set to cache for at least 1/2 hour
            if( $this -> _cache_length >= 1800 ) {

                // check for and retrieve the cached feed, if it's not found pull a fresh version, cache, and return it
                $_key = 'kp_tf_cache';
                
                // do we have a transient?
                $_t_ret = get_transient( $_key );

                // we do, so return it
                if( $_t_ret ) {
                    
                    // return the transient
                    return $_t_ret;
                } else {
                
                    // we don't do pull the feed
                    $_ret = $this -> pull_the_feed( );

                    // now cache it in a transient
                    set_transient( $_key, $_ret, intval( $this -> _cache_length ) );

                    // return the feed
                    return $_ret;
                }

            } else {

                // we aren't just dump out
                return array( );

            }

        }

        // do the actual pull here
        private function pull_the_feed( ) : array {

            // setup the endpoint URL
            $_url = $this -> _endpoint . '?screen_name=' . $this -> _user_profile . '&count=' . $this -> _post_count;

            // hold our response
            $_resp = '[]';

            // setup the parameters for the request
            $_params = array( 
                'sslverify' => false, 
                'headers' => array( 
                    'Authorization' => 'Bearer ' . $this -> _bearer_token, 
                    'Accept' => 'application/json'
                ),
            );
            
            // perform the request, setting our auth header
            $_req = wp_safe_remote_get( $_url, $_params );

            // make sure we have a valid response code before proceeding
            if( wp_remote_retrieve_response_code( $_req ) == 200 ) {

                // we do, so toss in our response
                $_resp = wp_remote_retrieve_body( $_req );
            }

            // Return an associated array (json decoded)            
            return json_decode( $_resp, true );

        }
        
    }

}
