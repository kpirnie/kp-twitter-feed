<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// make sure the class doesn't already exist
if( ! class_exists( 'CSF_Field_api_token' ) ) {

    // the settings class
    class CSF_Field_api_token extends CSF_Fields {

        // setup the construction of this new field
        public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
            
            // include the parent class construction
            parent::__construct( $field, $value, $unique, $where, $parent );

        }

        // render the field
        public function render( ) {

            // hold the value of the field
            $_val = $this -> value;

            // if the value is not empty
            if( ! empty( $_val ) ) {

                // we need to decrypt it
                $_val = KPTF_Common::kp_decrypt( $_val );

            }

            // write out the before field stuff
            echo $this -> field_before( );

            // write out the actual field
            echo '<input type="password" name="'. $this -> field_name( ) .'" value="'. $_val .'"'. $this -> field_attributes( ) .' />';

            // write out the after field stuff
            echo $this -> field_after( );

        }

    }

}
