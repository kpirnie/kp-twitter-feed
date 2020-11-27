<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');

class GYO_Twitter {

    // Let's work on our internal properties
    private $_endpoint;
    private $_consumer_key;
    private $_consumer_secret;
    private $_access_token;
    private $_access_secret;
    private $_profile;
    private $_post_count;
	private $_should_cache;
	private $_cache_period;

    // setup the local properties
    public function __construct( array $_args ) {
        if( empty( $_args ) ) {
            die( 'Our Twitter feed puller is not setup properly.' );
        }
        try {
            $this -> _endpoint = 'https://api.twitter.com/1.1/statuses/user_timeline.json';
            $this -> _consumer_key = $_args['consumer_key'];
            $this -> _consumer_secret = $_args['consumer_secret'];
            $this -> _access_token = $_args['access_token'];
            $this -> _access_secret = $_args['access_key'];
            $this -> _profile = $_args['profile'];
            $this -> _post_count = $_args['post_count'];
            $this -> _should_cache = filter_var( $_args['should_cache'], FILTER_VALIDATE_BOOLEAN );
			$this -> _cache_period = $_args['cache_period'];
        } catch ( Exception $e ) {
            die( $e->getMessage( ) );
        }
    }

    // pull our feed
    public function get_the_feed( ) : array {
        if( $this -> _should_cache ) {
            // check for and retrieve the cached feed, if it's not found pull a fresh version, cache, and return it
			$_key = 'gyotwit';
			$_t_ret = get_transient( $_key );
            if( $_t_ret ) {
				return $_t_ret;
			} else {
				$_ret = $this -> pull_the_feed( );
				set_transient( $_key, $_ret, $this -> _cache_period );
				return $_ret;
			}
        } else {
            // no cache allowed, let's pull everytime
            return $this -> pull_the_feed( );
        }
    }

	// format the post text per twitter formatting
	public function format_post_text( $txt ) {
		try{
			$ret = $txt;	
			// Parse any hyperlinks that may occur
			$ret = preg_replace( '/(http[s]{0,1}\:\/\/\S{4,})\s{0,}/ims', ' <a href="$1" target="_blank">$1</a> ', $ret );				
			// Parse any profile tags that may occur
			$ret = preg_replace( '/[@]+([A-Za-z0-9-_]+)/', ' <a href="http://twitter.com/$1" target="_blank">$0</a> ', $ret );
			// Parse any hastags that may occur
			$ret = preg_replace( '/[#]+([A-Za-z0-9-_]+)/', ' <a href="https://twitter.com/search?q=%23$1&src=hash" target="_blank">$0</a> ', $ret );
			return $ret;			
		}catch( Exception $e ){
            throw new Exception( $e->getMessage( ) );
		}
	}

	// format the post date like twitter does it
	public function format_post_date( $a ) {
		try{
			$b = strtotime( "now" ); 
			$c = strtotime( $a );
			$d = $b - $c;
			$minute = 60;
			$hour = $minute * 60;
			$day = $hour * 24;
			$week = $day * 7;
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
            throw new Exception( $e->getMessage( ) );
		}
	}

	// authorize us to be able to pull the feed
	private function auth_feed( ) {
		$oauth = array(
				'screen_name' => $this -> _profile,
				'count' => $this -> _post_count,
				'oauth_consumer_key' => $this -> _consumer_key,
				'oauth_nonce' => time( ),
				'oauth_signature_method' => 'HMAC-SHA1',
				'oauth_token' => $this -> _access_token,
				'oauth_timestamp' => time( ),
				'oauth_version' => '1.0' );
		// Build the base string we will need to pass to Twitter's OAuth
		$base_info = $this -> auth_string( $this -> _endpoint, 'GET', $oauth );
		$composite_key = rawurlencode( $this -> _consumer_secret ) . '&' . rawurlencode( $this -> _access_secret );
		$oauth_signature = base64_encode( hash_hmac( 'sha1', $base_info, $composite_key, true ) );
		$oauth['oauth_signature'] = $oauth_signature;		
		return array( $this -> auth_header( $oauth ), 'Expect:' );
    }

	// build the auth string
	private function auth_string( $baseURI, $method, $params ) {
		$r = array( );
		ksort( $params );
		foreach( $params as $key => $value ){
			$r[] = "$key=" . rawurlencode( $value );
		}
		return $method."&" . rawurlencode( $baseURI ) . '&' . rawurlencode( implode( '&', $r ) );
	}

	// build the auth headers
	private function auth_header( $oauth ) {
		$r = 'Authorization: OAuth ';
		$values = array( );
		foreach( $oauth as $key => $value )
			$values[] = "$key=" . rawurlencode( $value ) . "";
		$r .= implode( ', ', $values );
		return $r;
    }
    
    // do the actual pull here
    private function pull_the_feed( ) : array {
		// Set our CURL Options
		try{
			$opts = array( CURLOPT_HTTPHEADER => $this -> auth_feed( ),
						  CURLOPT_HEADER => false,
						  CURLOPT_URL => $this -> _endpoint . '?screen_name=' . $this -> _profile . '&count=' . $this -> _post_count . '',
						  CURLOPT_RETURNTRANSFER => true,
						  CURLOPT_SSL_VERIFYPEER => false );
			// Initialize our Curl Handle
			$ch = curl_init( );
			// Pass in our options
			curl_setopt_array( $ch, $opts );
			// Execute the request and get back the response
			$json = curl_exec( $ch );
			// Clean up...
			curl_close( $ch );
			unset( $opts );
            // Return an associated array (json decoded)            
			return json_decode( $json, true );
		}catch( Exception $e ){
            throw new Exception($e->getMessage( ) );
		}
    }

}

