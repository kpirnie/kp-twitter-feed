<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_TF_Settings {
	
	private $kp_tf_options;
	
	private function kp_tf_add_settings( ) {

		// Initialize our settings
		$this -> kp_tf_init_settings( );

		// Add in the menu link for the settings
		$this -> kp_tf_add_menu( );
	}
	
	// initialize and create our settings
	protected function kp_tf_init_settings( ) {

		// hook into our admin initialization
		add_action( 'admin_init', function( ) {

			// register our settings!
			register_setting(
				'kp_tf_option_group', // option_group
				'kp_tf_option_name', // option_name
				array( $this, 'kp_tf_sanitize' ) // sanitize_callback
			);
			add_settings_section(
				'kp_tf_setting_section', // id
				'', // title
				function( ) { return false; }, // callback
				'kp_tf_admin' // page
			);
			add_settings_field(
				'kp_tf_consumer_key', // id
				'Consumer Key', // title
				array( $this, 'kp_tf_consumer_key_callback' ), // callback
				'kp_tf_admin', // page
				'kp_tf_setting_section' // section
			);
			add_settings_field(
				'kp_tf_consumer_secret', // id
				'Consumer Secret', // title
				array( $this, 'kp_tf_consumer_secret_callback' ), // callback
				'kp_tf_admin', // page
				'kp_tf_setting_section' // section
			);
			add_settings_field(
				'kp_tf_access_token', // id
				'Access Token', // title
				array( $this, 'kp_tf_access_token_callback' ), // callback
				'kp_tf_admin', // page
				'kp_tf_setting_section' // section
			);
			add_settings_field(
				'kp_tf_access_secret', // id
				'Access Token Secret', // title
				array( $this, 'kp_tf_access_secret_callback' ), // callback
				'kp_tf_admin', // page
				'kp_tf_setting_section' // section
			);
			add_settings_field(
				'kp_tf_account', // id
				'Default Account?', // title
				array( $this, 'kp_tf_account_callback' ), // callback
				'kp_tf_admin', // page
				'kp_tf_setting_section' // section
			);
			add_settings_field(
				'kp_tf_post_count', // id
				'Default Post Count', // title
				array( $this, 'kp_tf_post_count_callback' ), // callback
				'kp_tf_admin', // page
				'kp_tf_setting_section' // section
			);
			add_settings_field(
				'kp_tf_process_links', // id
				'Process the Twitter specific links?', // title
				array( $this, 'kp_tf_process_links_callback' ), // callback
				'kp_tf_admin', // page
				'kp_tf_setting_section' // section
			);
			add_settings_field(
				'kp_tf_show_avatar', // id
				'Show the account avatar?', // title
				array( $this, 'kp_tf_show_avatar_callback' ), // callback
				'kp_tf_admin', // page
				'kp_tf_setting_section' // section
			);
			add_settings_field(
				'kp_tf_show_profile', // id
				'Show the profile link?', // title
				array( $this, 'kp_tf_show_profile_callback' ), // callback
				'kp_tf_admin', // page
				'kp_tf_setting_section' // section
			);
			add_settings_field(
				'kp_tf_cache_feed', // id
				'Should we cache the feed?', // title
				array( $this, 'kp_tf_cache_feed_callback' ), // callback
				'kp_tf_admin', // page
				'kp_tf_setting_section' // section
			);
			add_settings_field(
				'kp_tf_cache_period', // id
				'How long should we cache the feed for?', // title
				array( $this, 'kp_tf_cache_period_callback' ), // callback
				'kp_tf_admin', // page
				'kp_tf_setting_section' // section
			);

		} );
	}
	
	// add a link to the settings menu page
	protected function kp_tf_add_menu( ) {

		// hook into the admin menu action
		add_action( 'admin_menu', function( ) {

			// add our settings page
			add_submenu_page( 'options-general.php', 
				__( 'Twitter Feed Settings' ), 
				__( 'KP Twitter Feed' ), 
				'manage_options', 
				'kp_tf_settings',
				array( $this, 'kp_tf_create_settings_page' ) ); 
		} );

	}
	
	// create the actual options page
	function kp_tf_create_settings_page( ) {

		// get the options
		$this -> kp_tf_options = get_option( 'kp_tf_option_name' );
		
		// if we're clearing our cache
		if( isset( $_GET['del_cache'] ) && $_GET['del_cache'] == '1' ) {

			// delete the transient
			delete_transient( 'kp_tf_cache' );
			?>
			<div class="notice notice-success is-dismissible">
				<p><?php _e( 'Your feed cache has been successfully cleared.' ); ?></p>
			</div>
			<?php
		}
		?>
		<div class="wrap">
			<h2>KP Twitter Feed</h2>
			<p>Configure your Twitter Feed below. You will need to visit <a href="https://apps.twitter.com" target="_blank">Twitter Apps</a> for most of this information.</p>
			<form method="post" action="options.php">
				<?php
					wp_nonce_field( 'update-options' );
					settings_fields( 'kp_tf_option_group' );
					do_settings_sections( 'kp_tf_admin' );
					//submit_button( );
				?>
				<p class="submit">
					<input name="submit" id="submit" class="button button-primary" value="Save Changes" type="submit">
					<a href="?page=kp_tf_settings&del_cache=1" class="button button-success">Clear The Cache</a>
				</p>
			</form>
		</div>
		<?php
	}

	public function kp_tf_consumer_key_callback() {
		printf(
			'<input class="regular-text" type="password" name="kp_tf_option_name[kp_tf_consumer_key]" id="kp_tf_consumer_key" value="%s">',
			isset( $this->kp_tf_options['kp_tf_consumer_key'] ) ? esc_attr( $this->kp_tf_options['kp_tf_consumer_key']) : null
		);
	}
	
	public function kp_tf_consumer_secret_callback() {
		printf(
			'<input class="regular-text" type="password" name="kp_tf_option_name[kp_tf_consumer_secret]" id="kp_tf_consumer_secret" value="%s">',
			isset( $this->kp_tf_options['kp_tf_consumer_secret'] ) ? esc_attr( $this->kp_tf_options['kp_tf_consumer_secret']) : null
		);
	}
	
	public function kp_tf_access_token_callback() {
		printf(
			'<input class="regular-text" type="password" name="kp_tf_option_name[kp_tf_access_token]" id="kp_tf_access_token" value="%s">',
			isset( $this->kp_tf_options['kp_tf_access_token'] ) ? esc_attr( $this->kp_tf_options['kp_tf_access_token']) : null
		);
	}

	public function kp_tf_access_secret_callback() {
		printf(
			'<input class="regular-text" type="password" name="kp_tf_option_name[kp_tf_access_secret]" id="kp_tf_access_secret" value="%s">',
			isset( $this->kp_tf_options['kp_tf_access_secret'] ) ? esc_attr( $this->kp_tf_options['kp_tf_access_secret']) : null
		);
	}

	public function kp_tf_account_callback() {
		printf(
			'<input class="regular-text" type="text" name="kp_tf_option_name[kp_tf_account]" id="kp_tf_account" value="%s">',
			isset( $this->kp_tf_options['kp_tf_account'] ) ? esc_attr( $this->kp_tf_options['kp_tf_account']) : null
		);
	}
	
	public function kp_tf_post_count_callback() {
		printf(
			'<input class="regular-text" type="text" name="kp_tf_option_name[kp_tf_post_count]" id="kp_tf_post_count" value="%s">',
			isset( $this->kp_tf_options['kp_tf_post_count'] ) ? esc_attr( $this->kp_tf_options['kp_tf_post_count']) : 5
		);
	}
	
	public function kp_tf_process_links_callback( ) {
		?> 
		<fieldset>
			<?php $checked = ( isset( $this->kp_tf_options['kp_tf_process_links'] ) && $this->kp_tf_options['kp_tf_process_links'] === 'true' ) ? 'checked' : ( ! isset( $this->kp_tf_options['kp_tf_process_links'] ) ) ? 'checked' : '' ; ?>
			<label for="kp_tf_process_links-0"><input type="radio" name="kp_tf_option_name[kp_tf_process_links]" id="kp_tf_process_links-0" value="true" <?php echo $checked; ?>> Yes
			</label><br>
			<?php $checked = ( isset( $this->kp_tf_options['kp_tf_process_links'] ) && $this->kp_tf_options['kp_tf_process_links'] === 'false' ) ? 'checked' : '' ; ?>
			<label for="kp_tf_process_links-1"><input type="radio" name="kp_tf_option_name[kp_tf_process_links]" id="kp_tf_process_links-1" value="false" <?php echo $checked; ?>> No
			</label>
		</fieldset> <?php
	}
	
	public function kp_tf_show_avatar_callback( ) {
		?> 
		<fieldset>
			<?php $checked = ( isset( $this->kp_tf_options['kp_tf_show_avatar'] ) && $this->kp_tf_options['kp_tf_show_avatar'] === 'true' ) ? 'checked' : ( ! isset( $this->kp_tf_options['kp_tf_show_avatar'] ) ) ? 'checked' : '' ; ?>
			<label for="kp_tf_show_avatar-0"><input type="radio" name="kp_tf_option_name[kp_tf_show_avatar]" id="kp_tf_show_avatar-0" value="true" <?php echo $checked; ?>> Yes
			</label><br>
			<?php $checked = ( isset( $this->kp_tf_options['kp_tf_show_avatar'] ) && $this->kp_tf_options['kp_tf_show_avatar'] === 'false' ) ? 'checked' : '' ; ?>
			<label for="kp_tf_show_avatar-1"><input type="radio" name="kp_tf_option_name[kp_tf_show_avatar]" id="kp_tf_show_avatar-1" value="false" <?php echo $checked; ?>> No
			</label>
		</fieldset> <?php
	}

	public function kp_tf_show_profile_callback( ) {
		?> 
		<fieldset>
			<?php $checked = ( isset( $this->kp_tf_options['kp_tf_show_profile'] ) && $this->kp_tf_options['kp_tf_show_profile'] === 'true' ) ? 'checked' : ( ! isset( $this->kp_tf_options['kp_tf_show_profile'] ) ) ? 'checked' : '' ; ?>
			<label for="kp_tf_show_profile-0"><input type="radio" name="kp_tf_option_name[kp_tf_show_profile]" id="kp_tf_show_profile-0" value="true" <?php echo $checked; ?>> Yes
			</label><br>
			<?php $checked = ( isset( $this->kp_tf_options['kp_tf_show_profile'] ) && $this->kp_tf_options['kp_tf_show_profile'] === 'false' ) ? 'checked' : '' ; ?>
			<label for="kp_tf_show_profile-1"><input type="radio" name="kp_tf_option_name[kp_tf_show_profile]" id="kp_tf_show_profile-1" value="false" <?php echo $checked; ?>> No
			</label>
		</fieldset> <?php
	}

	public function kp_tf_cache_feed_callback( ) {
		?> 
		<hr />
		<fieldset>
			<?php $checked = ( isset( $this->kp_tf_options['kp_tf_cache_feed'] ) && $this->kp_tf_options['kp_tf_cache_feed'] === 'true' ) ? 'checked' : ( ! isset( $this->kp_tf_options['kp_tf_cache_feed'] ) ) ? 'checked' : '' ; ?>
			<label for="kp_tf_cache_feed-0"><input type="radio" name="kp_tf_option_name[kp_tf_cache_feed]" id="kp_tf_cache_feed-0" value="true" <?php echo $checked; ?>> Yes
			</label><br>
			<?php $checked = ( isset( $this->kp_tf_options['kp_tf_cache_feed'] ) && $this->kp_tf_options['kp_tf_cache_feed'] === 'false' ) ? 'checked' : '' ; ?>
			<label for="kp_tf_cache_feed-1"><input type="radio" name="kp_tf_option_name[kp_tf_cache_feed]" id="kp_tf_cache_feed-1" value="false" <?php echo $checked; ?>> No
			</label>
		</fieldset> <?php
	}

	public function kp_tf_cache_period_callback() {
		printf(
			'<input class="regular-text" type="number" name="kp_tf_option_name[kp_tf_cache_period]" id="kp_tf_cache_period" value="%s"><br /><small>In seconds.  0 equals indefinately.</small>',
			isset( $this->kp_tf_options['kp_tf_cache_period'] ) ? esc_attr( $this->kp_tf_options['kp_tf_cache_period']) : 7200
		);
	}

	
	public function kp_tf_sanitize( $input ) {

		// setup our return
		$sanitary_values = array();

		// sanitize all input
		if ( isset( $input['kp_tf_consumer_key'] ) ) {
			$sanitary_values['kp_tf_consumer_key'] = sanitize_text_field( $input['kp_tf_consumer_key'] );
		}

		if ( isset( $input['kp_tf_consumer_secret'] ) ) {
			$sanitary_values['kp_tf_consumer_secret'] = sanitize_text_field( $input['kp_tf_consumer_secret'] );
		}

		if ( isset( $input['kp_tf_access_token'] ) ) {
			$sanitary_values['kp_tf_access_token'] = sanitize_text_field( $input['kp_tf_access_token'] );
		}

		if ( isset( $input['kp_tf_access_secret'] ) ) {
			$sanitary_values['kp_tf_access_secret'] = sanitize_text_field( $input['kp_tf_access_secret'] );
		}

		if ( isset( $input['kp_tf_account'] ) ) {
			$sanitary_values['kp_tf_account'] = sanitize_text_field( $input['kp_tf_account'] );
		}

		if ( isset( $input['kp_tf_post_count'] ) ) {
			$sanitary_values['kp_tf_post_count'] = sanitize_text_field( $input['kp_tf_post_count'] );
		}

		if ( isset( $input['kp_tf_process_links'] ) ) {
			$sanitary_values['kp_tf_process_links'] = $input['kp_tf_process_links'];
		}

		if ( isset( $input['kp_tf_show_avatar'] ) ) {
			$sanitary_values['kp_tf_show_avatar'] = $input['kp_tf_show_avatar'];
		}

		if ( isset( $input['kp_tf_show_profile'] ) ) {
			$sanitary_values['kp_tf_show_profile'] = $input['kp_tf_show_profile'];
		}

		if ( isset( $input['kp_tf_cache_feed'] ) ) {
			$sanitary_values['kp_tf_cache_feed'] = $input['kp_tf_cache_feed'];
		}

		if ( isset( $input['kp_tf_cache_period'] ) ) {
			$sanitary_values['kp_tf_cache_period'] = intval( $input['kp_tf_cache_period'] );
		}

		// return the sanitized array
		return $sanitary_values;
	}
	
}