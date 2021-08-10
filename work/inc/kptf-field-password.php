<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// make sure the class doesn't already exist
if( ! class_exists( 'KPF_Field_password' ) ) {

    // the settings class
    class KPF_Field_password extends KPF_Fields {

        // a local variable to hold the set key for the encryption/decryption
        private ?string $_key;

        // a local variable to hold the set secret for the encryption/decryption
        private ?string $_secret;

        // setup the construction of this new field
        public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
            
            // include the parent class construction
            parent::__construct( $field, $value, $unique, $where, $parent );

        }

        // render the field
        public function render( ) {

            // set the encryption/decryption key
            $this -> _key = ( ! empty( $this -> field['key'] ) ) ? $this -> field['key'] : '';
            
            // set the encryption/decryption secret
            $this -> _secret = ( ! empty( $this -> field['secret'] ) ) ? $this -> field['secret'] : '';

            // hold the value of the field
            $_val = $this -> value;

            // if the value is not empty
            if( ! empty( $_val ) ) {

                // we need to decrypt it
                $_val = $this -> decrypt( $_val );

            }

            // write out the before field stuff
            echo $this -> field_before( );

            // write out the actual field
            echo '<input type="password" name="'. $this -> field_name( ) .'" value="'. $_val .'" />';

            // write out the after field stuff
            echo $this -> field_after( );

        }

        // private function to encrypt the value
        private function encrypt( ?string $_val ) : string {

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

                // generate a key based on the local key
                $_key = hash( 'sha256', $this -> _key );

                // generate an initialization vector based on the _p_key
                $_iv = substr( hash( 'sha256', $this -> _secret ), 0, 16 );

                // return the base64 encoded version of our encrypted string
                $_ret = base64_encode( openssl_encrypt( $_str, $_enc_method, $_key, 0, $_iv ) );

            }

            // return our string
            return $_ret;

        }

        // private function to decrypt the value
        private function decrypt( ?string $_val ) : string {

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

                // generate a key based on the local key
                $_key = hash( 'sha256', $this -> _key );

                // generate an initialization vector based on the local secret
                $_iv = substr( hash( 'sha256', $this -> _secret ), 0, 16 );

                // return the decrypted string
                $_ret = openssl_decrypt( base64_decode( $_str ), $_enc_method, $_key, 0, $_iv );

            }

            // return our string
            return $_ret;

        }

    }

}
