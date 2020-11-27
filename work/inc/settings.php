<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOTWIT_Settings {
	
	private $gyotwit_options;
	
	private function gyotwit_add_settings( ) {
		// Initialize our settings
		$this -> init_settings( );
		// Add in the menu link for the settings
		$this -> add_menu( );
	}
	
	// initialize and create our settings
	private function init_settings( ) {
		add_action( 'admin_init', function( ) {
			register_setting(
				'gyotwit_option_group', // option_group
				'gyotwit_option_name', // option_name
				array( $this, 'gyotwit_sanitize' ) // sanitize_callback
			);
			add_settings_section(
				'gyotwit_setting_section', // id
				'', // title
				function( ) { return false; }, // callback
				'gyotwit_admin' // page
			);
			add_settings_field(
				'gyotwit_consumer_key', // id
				'Consumer Key', // title
				array( $this, 'gyotwit_consumer_key_callback' ), // callback
				'gyotwit_admin', // page
				'gyotwit_setting_section' // section
			);
			add_settings_field(
				'gyotwit_consumer_secret', // id
				'Consumer Secret', // title
				array( $this, 'gyotwit_consumer_secret_callback' ), // callback
				'gyotwit_admin', // page
				'gyotwit_setting_section' // section
			);
			add_settings_field(
				'gyotwit_access_token', // id
				'Access Token', // title
				array( $this, 'gyotwit_access_token_callback' ), // callback
				'gyotwit_admin', // page
				'gyotwit_setting_section' // section
			);
			add_settings_field(
				'gyotwit_access_secret', // id
				'Access Token Secret', // title
				array( $this, 'gyotwit_access_secret_callback' ), // callback
				'gyotwit_admin', // page
				'gyotwit_setting_section' // section
			);
			add_settings_field(
				'gyotwit_account', // id
				'Default Account?', // title
				array( $this, 'gyotwit_account_callback' ), // callback
				'gyotwit_admin', // page
				'gyotwit_setting_section' // section
			);
			add_settings_field(
				'gyotwit_post_count', // id
				'Default Post Count', // title
				array( $this, 'gyotwit_post_count_callback' ), // callback
				'gyotwit_admin', // page
				'gyotwit_setting_section' // section
			);
			add_settings_field(
				'gyotwit_process_links', // id
				'Process the Twitter specific links?', // title
				array( $this, 'gyotwit_process_links_callback' ), // callback
				'gyotwit_admin', // page
				'gyotwit_setting_section' // section
			);
			add_settings_field(
				'gyotwit_show_avatar', // id
				'Show the account avatar?', // title
				array( $this, 'gyotwit_show_avatar_callback' ), // callback
				'gyotwit_admin', // page
				'gyotwit_setting_section' // section
			);
			add_settings_field(
				'gyotwit_show_profile', // id
				'Show the profile link?', // title
				array( $this, 'gyotwit_show_profile_callback' ), // callback
				'gyotwit_admin', // page
				'gyotwit_setting_section' // section
			);
			add_settings_field(
				'gyotwit_cache_feed', // id
				'Should we cache the feed?', // title
				array( $this, 'gyotwit_cache_feed_callback' ), // callback
				'gyotwit_admin', // page
				'gyotwit_setting_section' // section
			);
			add_settings_field(
				'gyotwit_cache_period', // id
				'How long should we cache the feed for?', // title
				array( $this, 'gyotwit_cache_period_callback' ), // callback
				'gyotwit_admin', // page
				'gyotwit_setting_section' // section
			);

		} );
	}
	
	// add a link to the settings menu page
	private function add_menu( ) {
		add_action( 'admin_menu', function( ) {
			add_submenu_page( 'options-general.php', 
				__( 'Twitter Feed Settings' ), 
				__( 'Twitter Feed' ), 
				'manage_options', 
				'gyo_twit_settings',
				array( $this, 'create_settings_page' ) ); 
		} );
	}
	
	function create_settings_page( ) {
		$this -> gyotwit_options = get_option( 'gyotwit_option_name' );
		if( $_GET['del_cache'] == '1' ){
			delete_transient( 'gyotwit' );
			?>
			<div class="notice notice-success is-dismissible">
				<p><?php _e( 'Your feed cache has been successfully cleared.' ); ?></p>
			</div>
			<?php
		}
		?>
		<div class="wrap">
			<h2>Get You Online Twitter Feed</h2>
			<p>Configure your Twitter Feed below. You will need to visit <a href="https://apps.twitter.com" target="_blank">Twitter Apps</a> for most of this information.</p>
			<form method="post" action="options.php">
				<?php
					wp_nonce_field( 'update-options' );
					settings_fields( 'gyotwit_option_group' );
					do_settings_sections( 'gyotwit_admin' );
					//submit_button( );
				?>
				<p class="submit">
					<input name="submit" id="submit" class="button button-primary" value="Save Changes" type="submit">
					<a href="?page=gyo_twit_settings&del_cache=1" class="button button-success">Clear The Cache</a>
				</p>
			</form>
		</div>
		<?php
	}

	public function gyotwit_consumer_key_callback() {
		printf(
			'<input class="regular-text" type="password" name="gyotwit_option_name[gyotwit_consumer_key]" id="gyotwit_consumer_key" value="%s">',
			isset( $this->gyotwit_options['gyotwit_consumer_key'] ) ? esc_attr( $this->gyotwit_options['gyotwit_consumer_key']) : null
		);
	}
	
	public function gyotwit_consumer_secret_callback() {
		printf(
			'<input class="regular-text" type="password" name="gyotwit_option_name[gyotwit_consumer_secret]" id="gyotwit_consumer_secret" value="%s">',
			isset( $this->gyotwit_options['gyotwit_consumer_secret'] ) ? esc_attr( $this->gyotwit_options['gyotwit_consumer_secret']) : null
		);
	}
	
	public function gyotwit_access_token_callback() {
		printf(
			'<input class="regular-text" type="password" name="gyotwit_option_name[gyotwit_access_token]" id="gyotwit_access_token" value="%s">',
			isset( $this->gyotwit_options['gyotwit_access_token'] ) ? esc_attr( $this->gyotwit_options['gyotwit_access_token']) : null
		);
	}

	public function gyotwit_access_secret_callback() {
		printf(
			'<input class="regular-text" type="password" name="gyotwit_option_name[gyotwit_access_secret]" id="gyotwit_access_secret" value="%s">',
			isset( $this->gyotwit_options['gyotwit_access_secret'] ) ? esc_attr( $this->gyotwit_options['gyotwit_access_secret']) : null
		);
	}

	public function gyotwit_account_callback() {
		printf(
			'<input class="regular-text" type="text" name="gyotwit_option_name[gyotwit_account]" id="gyotwit_account" value="%s">',
			isset( $this->gyotwit_options['gyotwit_account'] ) ? esc_attr( $this->gyotwit_options['gyotwit_account']) : null
		);
	}
	
	public function gyotwit_post_count_callback() {
		printf(
			'<input class="regular-text" type="text" name="gyotwit_option_name[gyotwit_post_count]" id="gyotwit_post_count" value="%s">',
			isset( $this->gyotwit_options['gyotwit_post_count'] ) ? esc_attr( $this->gyotwit_options['gyotwit_post_count']) : 5
		);
	}
	
	public function gyotwit_process_links_callback( ) {
		?> 
		<fieldset>
			<?php $checked = ( isset( $this->gyotwit_options['gyotwit_process_links'] ) && $this->gyotwit_options['gyotwit_process_links'] === 'true' ) ? 'checked' : ( ! isset( $this->gyotwit_options['gyotwit_process_links'] ) ) ? 'checked' : '' ; ?>
			<label for="gyotwit_process_links-0"><input type="radio" name="gyotwit_option_name[gyotwit_process_links]" id="gyotwit_process_links-0" value="true" <?php echo $checked; ?>> Yes
			</label><br>
			<?php $checked = ( isset( $this->gyotwit_options['gyotwit_process_links'] ) && $this->gyotwit_options['gyotwit_process_links'] === 'false' ) ? 'checked' : '' ; ?>
			<label for="gyotwit_process_links-1"><input type="radio" name="gyotwit_option_name[gyotwit_process_links]" id="gyotwit_process_links-1" value="false" <?php echo $checked; ?>> No
			</label>
		</fieldset> <?php
	}
	
	public function gyotwit_show_avatar_callback( ) {
		?> 
		<fieldset>
			<?php $checked = ( isset( $this->gyotwit_options['gyotwit_show_avatar'] ) && $this->gyotwit_options['gyotwit_show_avatar'] === 'true' ) ? 'checked' : ( ! isset( $this->gyotwit_options['gyotwit_show_avatar'] ) ) ? 'checked' : '' ; ?>
			<label for="gyotwit_show_avatar-0"><input type="radio" name="gyotwit_option_name[gyotwit_show_avatar]" id="gyotwit_show_avatar-0" value="true" <?php echo $checked; ?>> Yes
			</label><br>
			<?php $checked = ( isset( $this->gyotwit_options['gyotwit_show_avatar'] ) && $this->gyotwit_options['gyotwit_show_avatar'] === 'false' ) ? 'checked' : '' ; ?>
			<label for="gyotwit_show_avatar-1"><input type="radio" name="gyotwit_option_name[gyotwit_show_avatar]" id="gyotwit_show_avatar-1" value="false" <?php echo $checked; ?>> No
			</label>
		</fieldset> <?php
	}

	public function gyotwit_show_profile_callback( ) {
		?> 
		<fieldset>
			<?php $checked = ( isset( $this->gyotwit_options['gyotwit_show_profile'] ) && $this->gyotwit_options['gyotwit_show_profile'] === 'true' ) ? 'checked' : ( ! isset( $this->gyotwit_options['gyotwit_show_profile'] ) ) ? 'checked' : '' ; ?>
			<label for="gyotwit_show_profile-0"><input type="radio" name="gyotwit_option_name[gyotwit_show_profile]" id="gyotwit_show_profile-0" value="true" <?php echo $checked; ?>> Yes
			</label><br>
			<?php $checked = ( isset( $this->gyotwit_options['gyotwit_show_profile'] ) && $this->gyotwit_options['gyotwit_show_profile'] === 'false' ) ? 'checked' : '' ; ?>
			<label for="gyotwit_show_profile-1"><input type="radio" name="gyotwit_option_name[gyotwit_show_profile]" id="gyotwit_show_profile-1" value="false" <?php echo $checked; ?>> No
			</label>
		</fieldset> <?php
	}

	public function gyotwit_cache_feed_callback( ) {
		?> 
		<hr />
		<fieldset>
			<?php $checked = ( isset( $this->gyotwit_options['gyotwit_cache_feed'] ) && $this->gyotwit_options['gyotwit_cache_feed'] === 'true' ) ? 'checked' : ( ! isset( $this->gyotwit_options['gyotwit_cache_feed'] ) ) ? 'checked' : '' ; ?>
			<label for="gyotwit_cache_feed-0"><input type="radio" name="gyotwit_option_name[gyotwit_cache_feed]" id="gyotwit_cache_feed-0" value="true" <?php echo $checked; ?>> Yes
			</label><br>
			<?php $checked = ( isset( $this->gyotwit_options['gyotwit_cache_feed'] ) && $this->gyotwit_options['gyotwit_cache_feed'] === 'false' ) ? 'checked' : '' ; ?>
			<label for="gyotwit_cache_feed-1"><input type="radio" name="gyotwit_option_name[gyotwit_cache_feed]" id="gyotwit_cache_feed-1" value="false" <?php echo $checked; ?>> No
			</label>
		</fieldset> <?php
	}

	public function gyotwit_cache_period_callback() {
		printf(
			'<input class="regular-text" type="number" name="gyotwit_option_name[gyotwit_cache_period]" id="gyotwit_cache_period" value="%s"><br /><small>In seconds.  0 equals indefinately.</small>',
			isset( $this->gyotwit_options['gyotwit_cache_period'] ) ? esc_attr( $this->gyotwit_options['gyotwit_cache_period']) : 7200
		);
	}

	
	public function gyotwit_sanitize($input) {
		$sanitary_values = array();

		if ( isset( $input['gyotwit_consumer_key'] ) ) {
			$sanitary_values['gyotwit_consumer_key'] = sanitize_text_field( $input['gyotwit_consumer_key'] );
		}

		if ( isset( $input['gyotwit_consumer_secret'] ) ) {
			$sanitary_values['gyotwit_consumer_secret'] = sanitize_text_field( $input['gyotwit_consumer_secret'] );
		}

		if ( isset( $input['gyotwit_access_token'] ) ) {
			$sanitary_values['gyotwit_access_token'] = sanitize_text_field( $input['gyotwit_access_token'] );
		}

		if ( isset( $input['gyotwit_access_secret'] ) ) {
			$sanitary_values['gyotwit_access_secret'] = sanitize_text_field( $input['gyotwit_access_secret'] );
		}

		if ( isset( $input['gyotwit_account'] ) ) {
			$sanitary_values['gyotwit_account'] = sanitize_text_field( $input['gyotwit_account'] );
		}

		if ( isset( $input['gyotwit_post_count'] ) ) {
			$sanitary_values['gyotwit_post_count'] = sanitize_text_field( $input['gyotwit_post_count'] );
		}

		if ( isset( $input['gyotwit_process_links'] ) ) {
			$sanitary_values['gyotwit_process_links'] = $input['gyotwit_process_links'];
		}

		if ( isset( $input['gyotwit_show_avatar'] ) ) {
			$sanitary_values['gyotwit_show_avatar'] = $input['gyotwit_show_avatar'];
		}

		if ( isset( $input['gyotwit_show_profile'] ) ) {
			$sanitary_values['gyotwit_show_profile'] = $input['gyotwit_show_profile'];
		}

		if ( isset( $input['gyotwit_cache_feed'] ) ) {
			$sanitary_values['gyotwit_cache_feed'] = $input['gyotwit_cache_feed'];
		}

		if ( isset( $input['gyotwit_cache_period'] ) ) {
			$sanitary_values['gyotwit_cache_period'] = intval( $input['gyotwit_cache_period'] );
		}

		return $sanitary_values;
	}
	
}