<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

class KP_TF_Twitter {

    // Let's work on our internal properties
    private $_endpoint;
    private $_consumer_key;
    private $_consumer_secret;
    private $_access_token;
    private $_access_secret;
    private $_profile;
    private $_post_count;
	private $_cache_period;

    // setup the local properties
    public function __construct( array $_args ) {

		// if we don't have any arguments, die
        if( empty( $_args ) ) {

			// YIKES, we're not setup properly
            wp_die( 'Our Twitter feed puller is not setup properly.' );
		}
		
		// try to setup our properties
        try {

            $this -> _endpoint = 'https://api.twitter.com/1.1/statuses/user_timeline.json';
            $this -> _consumer_key = $_args['consumer_key'];
            $this -> _consumer_secret = $_args['consumer_secret'];
            $this -> _access_token = $_args['access_token'];
            $this -> _access_secret = $_args['access_key'];
            $this -> _profile = $_args['profile'];
            $this -> _post_count = $_args['post_count'];
			$this -> _cache_period = $_args['cache_period'];
			
        } catch ( Exception $e ) {

			// there was an issue, die
            wp_die( $e -> getMessage( ) );
        }
    }

    // pull our feed
    public function get_the_feed( ) : array {

        if( $this -> _cache_period > 0 ) {
			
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
				set_transient( $_key, $_ret, $this -> _cache_period );

				// return the feed
				return $_ret;
			}
        } else {
			
			// no cache allowed, let's pull everytime
            return $this -> pull_the_feed( );
        }
    }

	// format the post text per twitter formatting
	public function format_post_text( $txt ) : string {

		// hold our return
		$ret = $txt;	

		// let's try to do some parsing here...
		try{

			// Parse any hyperlinks that may occur
			$ret = preg_replace( '/(http[s]{0,1}\:\/\/\S{4,})\s{0,}/ims', ' <a href="$1" target="_blank">$1</a> ', $ret );				
			
			// Parse any profile tags that may occur
			$ret = preg_replace( '/[@]+([A-Za-z0-9-_]+)/', ' <a href="https://twitter.com/$1" target="_blank">$0</a> ', $ret );
			
			// Parse any hastags that may occur
			$ret = preg_replace( '/[#]+([A-Za-z0-9-_]+)/', ' <a href="https://twitter.com/search?q=%23$1&src=hash" target="_blank">$0</a> ', $ret );
			
		}catch( Exception $e ){
			
			// there was an issue!
			wp_die( $e->getMessage( ) );
		}

		// return our text
		return $ret;

	}

	// format the post date like twitter does it
	public function format_post_date( $a ) : string {

		// try
		try {

			// string NOW
			$b = strtotime( "now" );
			
			// string the date/time stamp
			$c = strtotime( $a );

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
				if( $d < 3 ) return "right now";
				if( $d < $minute ) return floor( $d ) . " seconds ago";
				if( $d < $minute * 2 ) return "about 1 minute ago";
				if( $d < $hour ) return floor( $d / $minute ) . " minutes ago";
				if( $d < $hour * 2 ) return "about 1 hour ago";
				if( $d < $day ) return floor( $d / $hour ) . " hours ago";
				if( $d > $day && $d < $day * 2 ) return "yesterday";
				if( $d < $day * 365 ) return floor( $d / $day ) . " days ago";
				return "over a year ago";
			}
		}catch( Exception $e ){

			// there was an issue, die!
            wp_die( $e->getMessage( ) );
		}
	}

	// authorize us to be able to pull the feed
	private function auth_feed( ) : string {

		// setup out oauth parameters
		$oauth = array(
			'screen_name' => $this -> _profile,
			'count' => $this -> _post_count,
			'oauth_consumer_key' => $this -> _consumer_key,
			'oauth_nonce' => time( ),
			'oauth_signature_method' => 'HMAC-SHA1',
			'oauth_token' => $this -> _access_token,
			'oauth_timestamp' => time( ),
			'oauth_version' => '1.0' 
		);

		// Build the base string we will need to pass to Twitter's OAuth
		$base_info = $this -> auth_string( $this -> _endpoint, 'GET', $oauth );

		// compose our secrets
		$composite_key = rawurlencode( $this -> _consumer_secret ) . '&' . rawurlencode( $this -> _access_secret );
		
		// encode the informaiton
		$oauth_signature = base64_encode( hash_hmac( 'sha1', $base_info, $composite_key, true ) );
		
		// set the oauth signature
		$oauth['oauth_signature'] = $oauth_signature;	
		
		// return the formatted authorization header
		return $this -> auth_header( $oauth );

	}

	// build the auth string
	private function auth_string( $baseURI, $method, $params ) : string {
		
		// hold our return
		$r = array( );

		// sort the parameters by key
		ksort( $params );

		// loop over the parameters
		foreach( $params as $key => $value ) {

			// add each to our return array
			$r[] = "$key=" . rawurlencode( $value );
		}

		// return the compiled string
		return $method."&" . rawurlencode( $baseURI ) . '&' . rawurlencode( implode( '&', $r ) );
	}

	// build the auth headers
	private function auth_header( $oauth ) : string {

		// hold the values
		$values = array( );

		// loop over the header array
		foreach( $oauth as $key => $value )

			// add them to our array
			$values[] = "$key=" . rawurlencode( $value );

		// return the value string
		return implode( ', ', $values );
    }
    
    // do the actual pull here
    private function pull_the_feed( ) : array {

		// setup the endpoint URL
		$_url = $this -> _endpoint . '?screen_name=' . $this -> _profile . '&count=' . $this -> _post_count;

		// hold our response
		$_resp = '[]';

		// try to setup curl
		try {

			// setup the parameters for the request
			$_params = array( 
				'sslverify' => false, 
				'headers' => array( 
					'Authorization' => 'OAuth ' . $this -> auth_feed( ), 
					'Accept' => 'application/json'
				),
			);

			// perform the request, setting our auth header
			$_req = wp_remote_request( $_url, $_params );

			// make sure we have a valid response code before proceeding
			if( wp_remote_retrieve_response_code( $_req ) == 200 ) {

				// we do, so toss in our response
				$_resp = wp_remote_retrieve_body( $_req );
			}

            // Return an associated array (json decoded)            
			return json_decode( $_resp, true );

		} catch( Exception $e ) {

			// there was an issue
            wp_die( $e -> getMessage( ) );
		}
    }

}

