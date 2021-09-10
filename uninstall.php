<?php
/** 
 * Plugin Uninstaller
 * 
 * Uninstall the settings
 * 
 * @since 7.3
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin's Twitter Feed Puller Plugin
 * 
*/

// make sure we're actually supposed to be doing this
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) || ! WP_UNINSTALL_PLUGIN ||
	dirname( WP_UNINSTALL_PLUGIN ) != dirname( plugin_basename( __FILE__ ) ) ) {
	exit;
}

// our settings framework id
$_settings_id = 'kptf-settings';

// delete the option
delete_option( $_settings_id );
