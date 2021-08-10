<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// make sure the class doesn't already exist
if( ! class_exists( 'KPTF_Settings' ) ) {

    // the settings class
    class KPTF_Settings {

        // our public settings method
        public function kp_tf_settings( ) : void {
            
            // add the admin menu
            $this -> kptf_add_menu( );

        }

        // add the admin menu item
        private function kptf_add_menu( ) : void {

            // make sure our field framework actually exists
            if( class_exists( 'KPF' ) ) {

                // our settings framework id
                $_settings_id = 'kptf-settings';

                // create the main options page
                KPF::createOptions( $_settings_id, array(
                    'menu_title' => __( 'Twitter Feed' ),
                    'menu_slug'  => 'kptf_settings',
                    'menu_capability' => 'activate_plugins',
                    'menu_icon' => 'dashicons-twitter',
                    'show_in_network' => false,
                    'show_reset_all' => false,
                    'show_reset_section' => false,
                    'show_bar_menu' => false,
                    'sticky_header' => false,  
                    'ajax_save' => false,           
                    'framework_title' => __( 'Twitter Feed Puller <small>by Kevin C. Pirnie</small>' ),
                    'footer_credit' => __( 'Thank you for creating with <a href="https://kevinpirnie.com/" target="_blank">Kevin Pirnie</a>!' )
                ) );

                // after the save occurs, clear WP option cache
                add_filter( 'csf_{$_settings_id}_saved', function( ) : void {

                    KPTF_Common::kptf_clear_cache( );

                } );

                // The settings for the plugin
                KPF::createSection( $_settings_id, 
                    array(
                        'title'  => __( 'Feed Access Settings' ),
                        'fields' => $this -> kptf_create_feed_settings( ),
                        'description' => __( 'Please see here to create your app necessary to pull your feed. <a href="https://developer.twitter.com/en/portal/dashboard" target="_blank">https://developer.twitter.com/en/portal/dashboard</a>.  Instructions can be found in our documentation.' )
                    )
                );

                // the default styling for the front-end output
                KPF::createSection( $_settings_id, 
                    array(
                        'title'  => __( 'Feed Display &amp; Styling' ),
                        'fields' => $this -> kptf_create_styling_settings( ),
                    )
                );

                // the documentation "page"
                KPF::createSection( $_settings_id, 
                    array(
                        'title'  => __( 'Documentation' ),
                        'fields' => array(
                            array(
                                'type' => 'content',
                                'content' => '<h1>Documentation Goes Here!</h1>'//file_get_contents( WPSH_PATH . '/work/doc.php' )
                            )
                        ),
                    )
                );

                // setup and exports "page"
                KPF::createSection( $_settings_id, 
                    array(
                        'title'  => __( 'Export/Import Settings' ),
                        'fields' => array(
                            array(
                                'type' => 'backup',
                            ),
                        ),
                    )
                );

            }

        }

        // create the styling settings
        public function kptf_create_styling_settings( bool $_in_sc = false ) : array {

            // return an array of the settings
            return array(

                // how many articles do we want
                array(
                    'id' => ( $_in_sc ) ? 'post_count' : 'kp_tf_post_count',
                    'type' => 'number',
                    'title' => __( 'Post Count' ),
                    'minimum' => 5,
                    'maximum' => 100,
                    'desc' => __( 'Please enter the number of posts we should pull between 5 and 100.' ),
                    'default' => 5,
                ),

                // render as list or containers
                array(
                    'id' => ( $_in_sc ) ? 'render_type' : 'kp_tf_render_type',
                    'type' => 'radio',
                    'options' => array(
                        1 => __( 'List' ),
                        2 => __( 'Containers' ),
                    ),
                    'inline' => true,
                    'title' => __( 'Render Type' ),
                    'desc' => __( 'Select if you would like the feed to be rendered as an unordered list, or as containers.' ),
                    'default' => 1,
                ),

                // show the profile?
                array(
                    'id' => ( $_in_sc ) ? 'render_show_profile' : 'kp_tf_render_show_profile',
                    'type' => 'switcher',
                    'title' => __( 'Show Profile?' ),
                    'desc' => __( 'Do you want to show the tweet\'s username and link to their profile?' ),
                    'default' => true,
                ),

                // show the user's avatar?
                array(
                    'id' => ( $_in_sc ) ? 'render_show_avatar' : 'kp_tf_render_show_avatar',
                    'type' => 'switcher',
                    'title' => __( 'Show Avatar?' ),
                    'desc' => __( 'Do you want to show the tweet\'s user\'s avatar?' ),
                    'default' => true,
                    'dependency' => array( ( $_in_sc ) ? 'render_show_profile' : 'kp_tf_render_show_profile', '==', true ),
                ),

                // process links in the posts?
                array(
                    'id' => ( $_in_sc ) ? 'render_process_links' : 'kp_tf_render_process_links',
                    'type' => 'switcher',
                    'title' => __( 'Process Links?' ),
                    'desc' => __( 'Do you want to process and format the links in the posts? (this will properly format the links for links, tags, and hastags)' ),
                    'default' => true,
                ),
                
                // container class
                array(
                    'id' => ( $_in_sc ) ? 'render_container_class' : 'kp_tf_render_container_class',
                    'type' => 'text',
                    'title' => __( 'Container Class(es)' ),
                    'desc' => __( 'Add any extra space-delimited CSS classes you would like.<br />Already included class: <code>.uk-container</code>' ),
                ),

                // header container class
                array(
                    'id' => ( $_in_sc ) ? 'render_header_container_class' : 'kp_tf_render_header_container_class',
                    'type' => 'text',
                    'title' => __( 'Header Container Class(es)' ),
                    'desc' => __( 'Add any extra space-delimited CSS classes you would like. This is only applicable if either the profile or avatar are shown.<br />Already included class: <code>.uk-card-header</code>' ),
                ),

                // item container class
                array(
                    'id' => ( $_in_sc ) ? 'render_item_container_class' : 'kp_tf_render_item_container_class',
                    'type' => 'text',
                    'title' => __( 'Item Container Class(es)' ),
                    'desc' => __( 'Add any extra space-delimited CSS classes you would like.<br />Already included class: <code>.uk-card</code>' ),
                ),

                // profile container class (if allowed)
                array(
                    'id' => ( $_in_sc ) ? 'render_profile_container_class' : 'kp_tf_render_profile_container_class',
                    'type' => 'text',
                    'title' => __( 'Profile Container Class(es)' ),
                    'desc' => __( 'Add any extra space-delimited CSS classes you would like.<br />Already included class: <code>.uk-width-expand</code>' ),
                    'dependency' => array( ( $_in_sc ) ? 'render_show_profile' : 'kp_tf_render_show_profile', '==', true ),
                ),

                // profile class (if allowed)
                array(
                    'id' => ( $_in_sc ) ? 'render_profile_class' : 'kp_tf_render_profile_class',
                    'type' => 'text',
                    'title' => __( 'Profile Class(es)' ),
                    'desc' => __( 'Add any extra space-delimited CSS classes you would like.<br />Already included class: <code>.uk-card-title</code>' ),
                    'dependency' => array( ( $_in_sc ) ? 'render_show_profile' : 'kp_tf_render_show_profile', '==', true ),
                ),

                // avatar container class (if allowed)
                array(
                    'id' => ( $_in_sc ) ? 'render_avatar_container_class' : 'kp_tf_render_avatar_container_class',
                    'type' => 'text',
                    'title' => __( 'Avatar Container Class(es)' ),
                    'desc' => __( 'Add any extra space-delimited CSS classes you would like.<br />Already included class: <code>.uk-width-auto</code>' ),
                    'dependency' => array( ( $_in_sc ) ? 'render_show_avatar' : 'kp_tf_render_show_avatar', '==', true ),
                ),

                // avatar class (if allowed)
                array(
                    'id' => ( $_in_sc ) ? 'render_avatar_class' : 'kp_tf_render_avatar_class',
                    'type' => 'text',
                    'title' => __( 'Avatar Class(es)' ),
                    'desc' => __( 'Add any extra space-delimited CSS classes you would like.<br />Already included class: <code>.uk-img</code>' ),
                    'dependency' => array( ( $_in_sc ) ? 'render_show_avatar' : 'kp_tf_render_show_avatar', '==', true ),
                ),

                // tweet text container class
                array(
                    'id' => ( $_in_sc ) ? 'render_text_container_class' : 'kp_tf_render_text_container_class',
                    'type' => 'text',
                    'title' => __( 'Tweet Text Class(es)' ),
                    'desc' => __( 'Add any extra space-delimited CSS classes you would like.<br />Already included class: <code>.uk-card-body</code>' ),
                ),

                // tweet date container class
                array(
                    'id' => ( $_in_sc ) ? 'render_date_container_class' : 'kp_tf_render_date_container_class',
                    'type' => 'text',
                    'title' => __( 'Date Container Class(es)' ),
                    'desc' => __( 'Add any extra space-delimited CSS classes you would like.<br />Already included class: <code>.uk-card-footer</code>' ),
                ),

                // tweet date class
                array(
                    'id' => ( $_in_sc ) ? 'render_date_class' : 'kp_tf_render_date_class',
                    'type' => 'text',
                    'title' => __( 'Date Class(es)' ),
                    'desc' => __( 'Add any extra space-delimited CSS classes you would like.<br />Already included class: <code>.uk-text-meta</code>' ),
                ),
                
            );

        }

        // create the actual settings
        protected function kptf_create_feed_settings( ) : array {

            // return an array of our settings
            return array(

                /*
                // API Key
                array(
                    'id' => 'kp_tf_api_key',
                    'type' => 'text',
                    'title' => __( 'API Key' ),
                    'desc' => __( 'Please be very careful inputting this, while we will make every effort to encrypt this while storing it in your sites database, nothing is fool proof.' ),
                    'attributes' => array( 'type' => 'password' ),
                ),

                // API Secret
                array(
                    'id' => 'kp_tf_api_secret',
                    'type' => 'text',
                    'title' => __( 'API Secret' ),
                    'desc' => __( 'Please be very careful inputting this, while we will make every effort to encrypt this while storing it in your sites database, nothing is fool proof.' ),
                    'attributes' => array( 'type' => 'password' ),
                ),
                
                // API Access Token
                array(
                    'id' => 'kp_tf_access_token',
                    'type' => 'text',
                    'title' => __( 'Access Token' ),
                    'desc' => __( 'Please be very careful inputting this, while we will make every effort to encrypt this while storing it in your sites database, nothing is fool proof.' ),
                    'attributes' => array( 'type' => 'password' ),
                ),
                
                // API Access Secret
                array(
                    'id' => 'kp_tf_access_secret',
                    'type' => 'text',
                    'title' => __( 'Access Secret' ),
                    'desc' => __( 'Please be very careful inputting this, while we will make every effort to encrypt this while storing it in your sites database, nothing is fool proof.' ),
                    'attributes' => array( 'type' => 'password' ),
                ),
                */

                // API Access Secret
                array(
                    'id' => 'kp_tf_bearer_token',
                    'type' => 'password',
                    'key' => 'KevinPirnie1975',
                    'secret' => 'KevinPirnie1975',
                    'title' => __( 'Bearer Token' ),
                    'desc' => __( 'Please be very careful inputting this, while we will make every effort to encrypt this while storing it in your sites database, nothing is fool proof.' ),
                ),                

                // user profile to pull
                array(
                    'id' => 'kp_tf_user_profile',
                    'type' => 'text',
                    'title' => __( 'User Profile' ),
                    'default' => __( 'kevin_pirnie' ),
                    'desc' => __( 'Please enter the default username of the feed we will be pulling.' ),
                ),
                
                // how long to cache it for
                array(
                    'id' => 'kp_tf_cache_length',
                    'type' => 'number',
                    'title' => __( 'Cache Length' ),
                    'minimum' => 1800,
                    'desc' => __( 'Please enter the number of seconds to cache the feed for. Default is 1 hour, minimum is 1/2 hour.' ),
                    'default' => 3600,
                ),

            );

        }

    }

}
