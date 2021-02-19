<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// include the use of carbon fields
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// include the widgets CF class
include_once( KPTF_PATH . '/vendor/htmlburger/carbon-fields/core/Widget/Widget.php' );

class KP_TF_Widgets {

    // add our widgets
    public function kp_tf_add_widgets( ) {

        // register our widget
        register_widget( 'KP_TF_Feed_Widget' );
    }

}

// build our feed widget
class KP_TF_Feed_Widget extends Carbon_Fields\Widget\Widget {

    // Register widget function. Must have the same name as the class
    public function __construct( ) {

        // setup the widget
        $this -> setup( 'kp_tf_widget', __( 'Twitter Feed' ), __( 'Use this widget to configure and display the Twitter feed.' ), 
        array(
            Field::make( 'text', 'kp_tf_title', __( 'Title' ) ),
            Field::make( 'text', 'kp_tf_profile', __( 'Profile' ) )
                -> help_text( __( 'Enter in the profile name that you would like to pull.  Please note that the account must be attached to your API keys.' ) )
                -> set_default_value( get_tf_option( 'account' ) ),
            Field::make( 'select', 'kp_tf_post_count', __( 'Number of posts?' ) )
                -> set_options( array_combine( range( 1, 10 ), range( 1, 10 ) ) )
                -> set_default_value( get_tf_option( 'post_count' ) ),
            Field::make( 'checkbox', 'kp_tf_process_links', __( 'Process the post links?' ) )
                -> set_option_value( 'yes' ),
            Field::make( 'checkbox', 'kp_tf_show_profile', __( 'Show the profile link?' ) )
                -> set_option_value( 'yes' ),
            Field::make( 'checkbox', 'kp_tf_show_avatar', __( 'Show the profile avatar??' ) )
                -> set_option_value( 'yes' ),
        ) );
    }

    // Called when rendering the widget in the front-end
    public function front_end( $_args, $_inst ) {

        // render the title
        _e( $_args['before_title'] . sanitize_text_field( $_inst['kp_tf_title'] ) . $_args['after_title'] );

        // render the actual widget content
        $this -> get_feed( $_inst );

    }

    // get our actual feed for display
    private function get_feed( array $_opts ) : void {

        // if we have an argument here
        $_show_profile = filter_var( $_opts['kp_tf_show_profile'], FILTER_VALIDATE_BOOLEAN);

        // if we have an argument here
        $_show_avatar = filter_var( $_opts['kp_tf_show_avatar'], FILTER_VALIDATE_BOOLEAN);

        // if we have an argument here
        $_process_links = filter_var( $_opts['kp_tf_process_links'], FILTER_VALIDATE_BOOLEAN);

        // if we have an argument here, otherwise... use mine
        $_profile = ( sanitize_text_field( $_opts['kp_tf_profile'] ) ) ?? 'kevin_pirnie';

        // how many?
        $_post_count = ( sanitize_text_field( $_opts['kp_tf_post_count'] ) ) ?? 5;
        
        // setup our class to pull what we'll need
        $_args = array(
            'consumer_key' => ( get_tf_option( 'consumer_key' ) ) ?? null,
            'consumer_secret' => ( get_tf_option( 'consumer_secret' ) ) ?? null,
            'access_token' => ( get_tf_option( 'access_token' ) ) ?? null,
            'access_key' => ( get_tf_option( 'access_secret' ) ) ?? null,
            'profile' => $_profile,
            'post_count' => $_post_count,
            'cache_period' => ( get_tf_option( 'cache_period' ) ) ?? 7200,
        );

        // fire up our class
        $_feed = new KP_TF_Twitter( $_args );

        // pull in the feed:
        $_tf = $_feed -> get_the_feed( );

        // render the feed
        echo KP_TF_Feed_Formatter::kp_tf_feed_render( $_tf, $_show_profile, $_show_avatar, $_process_links );

        // clean up
        unset( $_tf );

    }

}