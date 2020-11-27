<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_TF_Widgets {

    // add our widgets
    private function kp_tf_add_widgets( ) {

        // register our widget
        register_widget( 'KP_TF_Feed_Widget' );
    }

}

// build our feed widget
class KP_TF_Feed_Widget extends WP_Widget {

    // register our widget
    function __construct( ) {
		parent::__construct( 'KP_TF_Feed_Widget',
							'Twitter Feed',
							array( 'description' => "Displays your Twitter Feed.  Configure your feed in the settings." ) );
	}

    // widget settings
	function update( $new, $old ) {
		$_old = $old;
		$_old['title'] = strip_tags( $new['title'] );
		$_old['numberOfPosts'] = strip_tags( $new['numberOfPosts'] );		
		return $_old;
	}
	
	function form( $inst ) {
		$title = ( $inst ) ? esc_attr( $inst['title'] ) : '' ;
		$numberOfPosts = ( $inst ) ? esc_attr( $inst['numberOfPosts'] ) : 5 ;
		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'numberOfPosts' ); ?>"><?php echo __( 'Title' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo $title; ?>" />
		</p>
		<p>
			<label for="<?php echo $this->get_field_id( 'numberOfPosts' ); ?>"><?php echo __( 'Number of Posts' ); ?></label>
			<select id="<?php echo $this->get_field_id( 'numberOfPosts' ); ?>" name="<?php echo $this->get_field_name( 'numberOfPosts' ); ?>">
			<?php
				for( $x = 1; $x <= 10; ++$x ) {
					?>
					<option <?php echo $x == $numberOfPosts ? 'selected="selected"' : ''; ?> value="<?php echo $x; ?>"><?php echo $x; ?></option>
					<?php
				}
				?>
			</select>
		</p>
		<?php
	}	


    // the actual widget
    function widget( $args, $inst ){
		extract( $args );
		global $is_widget;
		$is_widget = true;
        $title = apply_filters( 'widget_title', $inst['title'] );
		$num_posts = $inst['numberOfPosts'];
		echo $before_widget;
		if( $title ) {
			echo $before_title . $title . $after_title;
		}
		$this -> get_feed( $num_posts );
		echo $after_widget;
    }

    // get our actual feed for display
    function get_feed( $_posts ) {

        // get the feed options
        $_opts = get_option( 'kp_tf_option_name' );
        $_show_profile = filter_var( ( $_opts['kp_tf_show_profile'] ) ?? true, FILTER_VALIDATE_BOOLEAN );
        $_show_avatar = filter_var( ( $_opts['kp_tf_show_avatar'] ) ?? true, FILTER_VALIDATE_BOOLEAN );
        $_process_links = filter_var( ( $_opts['kp_tf_process_links'] ) ?? true, FILTER_VALIDATE_BOOLEAN );

        // setup our class to pull what we'll need
        $_args = array(
            'consumer_key' => ( $_opts['kp_tf_consumer_key'] ) ?? null,
            'consumer_secret' => ( $_opts['kp_tf_consumer_secret'] ) ?? null,
            'access_token' => ( $_opts['kp_tf_access_token'] ) ?? null,
            'access_key' => ( $_opts['kp_tf_access_secret'] ) ?? null,
            'profile' => ( $_opts['kp_tf_account'] ) ?? 'getyou_online',
            'post_count' => ( $_posts) ?? ( $_opts['kp_tf_post_count'] ),
            'should_cache' => ( $_opts['kp_tf_cache_feed'] ) ?? true,
            'cache_period' => ( $_opts['kp_tf_cache_period'] ) ?? 7200,
        );

        // fire up our class
        $_feed = new KP_TF_Twitter( $_args );

        // pull in the feed:
        $_tl = $_feed -> get_the_feed( );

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

        // clean up
        unset( $_tl );

    }

}