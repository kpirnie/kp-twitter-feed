<?php
/** 
 * Twitter Feed Shortcoder
 * 
 * Sets up the feed shortcoder
 * 
 * @since 7.3
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin's Twitter Feed Puller Plugin
 * 
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

// make sure the class doesn't already exist
if( ! class_exists( 'KPTF_Shortcoder' ) ) {

    /** 
     * Class KPTF_Shortcoder
     * 
     * The class to create the shortcoder
     * 
     * @since 7.3
     * @access public
     * @author Kevin Pirnie <me@kpirnie.com>
     * @package Kevin's Twitter Feed Puller Plugin
     * 
    */
    class KPTF_Shortcoder {

        /** 
         * kp_tf_shortcoder
         * 
         * The method is responsible for adding the settings for the shortcoder
         * 
         * @since 7.3
         * @access public
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @return void This method does not return anything
         * 
        */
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

            // create the section
            KPF::createSection( $_sc_prefix, array(
                'title'     => __( 'Display Feed' ),
                'view'      => 'normal',
                'shortcode' => 'kptf_display_feed',
                'fields'    => $this -> kptf_cs_settings( ),
            ) );

        }

        /** 
         * kp_tf_render_shortcode
         * 
         * The method is responsible for adding the shortcoder
         * 
         * @since 7.3
         * @access public
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @return void This method does not return anything
         * 
        */
        public function kp_tf_render_shortcode( ) : void {

            // add the shortcode for rendering in the front-end content
            add_shortcode( 'kptf_display_feed', function( $_args ) : void {

                // if the arguments are NOT an array
                if( ! is_array( $_args ) ) {

                    // force it to be an empty one
                    $_args = array( );

                }

                // return the static feed renderer
                echo KPTF_Common::render_the_feed( $_args );
                
            } );

        }

        /** 
         * kptf_cs_settings
         * 
         * The method is responsible for adding the shortcoder
         * 
         * @since 7.3
         * @access private
         * @author Kevin Pirnie <me@kpirnie.com>
         * @package Kevin's Twitter Feed Puller Plugin
         * 
         * @return array Returns an array of the settings used for the shortcode selector
         * 
        */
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
