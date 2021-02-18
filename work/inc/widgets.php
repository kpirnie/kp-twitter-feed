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
        $this->setup( 'kp_tf_widget', __( 'Twitter Feed' ), __( 'Use this widget to configure and display the Twitter feed.' ), 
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
    function front_end( $_args, $_inst ) {

        // render the title
        _e( $_args['before_title'] . $_inst['kp_tf_title'] . $_args['after_title'] );

        // render the actual widget content
        $this -> get_feed( $_inst );

    }
    


    // get our actual feed for display
    private function get_feed( array $_opts ) : void {

        /*
        array(6) {
            ["kp_tf_title"]=>
            string(11) "Latest News"
            ["kp_tf_profile"]=>
            string(12) "kevin_pirnie"
            ["kp_tf_post_count"]=>
            int(3)
            ["kp_tf_process_links"]=>
            bool(true)
            ["kp_tf_show_profile"]=>
            bool(false)
            ["kp_tf_show_avatar"]=>
            bool(false)
        }
        */
        
        // setup our class to pull what we'll need
        $_args = array(
            'consumer_key' => ( get_tf_option( 'consumer_key' ) ) ?? null,
            'consumer_secret' => ( get_tf_option( 'consumer_secret' ) ) ?? null,
            'access_token' => ( get_tf_option( 'access_token' ) ) ?? null,
            'access_key' => ( get_tf_option( 'access_secret' ) ) ?? null,
            'profile' => ( get_tf_option( 'account' ) ) ?? 'kevin_pirnie',
            'post_count' => ( get_tf_option( 'post_count' ) ) ?? 5,
            'cache_period' => ( get_tf_option( 'cache_period' ) ) ?? 7200,
        );

        // fire up our class
        $_feed = new KP_TF_Twitter( $_args );

        // pull in the feed:
        $_tf = $_feed -> get_the_feed( );

        /*
        // loop our feed, and pull what we need
        for ( $i = 0; $i < $_posts; ++ $i ) {

            // setup some variables
            $name = $_tl[$i]['user']['name'];
            $date = $_tl[$i]['created_at'];
            $text = $_tl[$i]['text'];
            $profimag = ( empty( $_SERVER['HTTPS'] ) ) ? $_tl[$i]['user']['profile_image_url']: $_tl[$i]['user']['profile_image_url_https'];
            ?>
            <div class="twitter-feed twitter-feed-block">
                <div class="twitter-feed-header">
                    <div class="unit unit-xs-horizontal">
                        <?php if( $_show_avatar ) { ?>
                            <div class="unit-left">
                                <img class="twitter-feed-avatar twitter-image d-none d-lg-block" data-avatar="src" alt="<?php echo $name; ?>" src="<?php echo $profimag; ?>">
                            </div>
                        <?php } ?>
                        <div class="unit-body">
                            <div class="twitter-feed-name">
                                <?php if( $_show_profile ) { ?>
                                    <h5 data-user_name="text"><a href="https://twitter.com/<?php echo $_opts['kp_tf_account']; ?>" target="_blank"><?php echo $name; ?></a></h5>
                                <?php } ?>
                                <time data-date="text" data-datetime="datetime" datetime="<?php echo $date; ?>">
                                    <?php echo $_feed -> format_post_date( $date ); ?>
                                </time>
                            </div>
                            <div class="twitter-feed-content" data-tweet="text">
                                <?php 
                                if( $_process_links ) {
                                    echo $_feed -> format_post_text( $text ); 
                                } else {
                                    echo $text;
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }

        */

        // clean up
        unset( $_tf );

    }

}