<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// make sure the class doesn't already exist
if( ! class_exists( 'KPTF_Shortcoder' ) ) {

    // our shortcoder class
    class KPTF_Shortcoder {

        // publicly build out our shortcoder
        public function kp_tf_shortcoder( ) : void {

            // setup the shortcode prefix
            $_sc_prefix = 'kp_tf_shortcodes';

            // create the shortcoder
            KPF::createShortcoder( $_sc_prefix, array(
                'gutenberg' => array(
                    'title' => __( 'Twitter Feed Shortcodes' ),
                    'description' => __( 'Select and insert the Twitter Feed shortcodes' ),
                    'icon' => 'shortcode',
                ),
                'button_title' => __( 'Add Twitter Feed Shortcodes' ),
            ) );

            KPF::createSection( $_sc_prefix, array(
                'title'     => __( 'Display Feed' ),
                'view'      => 'normal',
                'shortcode' => 'kptf_display_feed',
                'fields'    => $this -> kptf_cs_settings( ),
            ) );

        }

        // publicly render the shortcode
        public function kp_tf_render_shortcode( ) : void {

            // add the shortcode for rendering in the front-end content
            add_shortcode( 'kptf_display_feed', function( $_args ) : void {

                // return the static feed renderer
                echo KPTF_Common::render_the_feed( $_args );
                
            } );

        }

        // get the settings we'll need to use for this
        private function kptf_cs_settings( ) : array {

            // hold the return array
            $_ret = array(
                array(
                    'id' => 'user_profile',
                    'type' => 'text',
                    'title' => __( 'User Profile' ),
                    'default' => __( 'kevin_pirnie' ),
                    'desc' => __( 'Please enter the default username of the feed we will be pulling.' ),
                )
            );

            // we can re-use the styling settings
            $_sett = new KPTF_Settings( );

            // replace strings in the settings array keys
            $_setts = $_sett -> kptf_create_styling_settings( true );

            // return the array above with the styling settings array
            return array_merge( $_ret, $_setts );

        }

    }

}
