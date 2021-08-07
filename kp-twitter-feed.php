<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

/*
Plugin Name:  KP Twitter Feed
Plugin URI:   https://kevinpirnie.com
Description:  Creates a widget and shortcode for displaying a twitter timeline feed from a user utilizing the Twitter API.
Version:      2.0.01
Author:       Kevin C Pirnie
Author URI:   https://kevinpirnie.com
License:      GPLv3
License URI:  https://www.gnu.org/licenses/gpl-3.0.html
*/

// setup the full page to this plugin
define( 'KPTF_PATH', dirname( __FILE__ ) );

// setup the directory name
define( 'KPTF_DIRNAME', basename( dirname( __FILE__ ) ) );

// setup the primary plugin file name
define( 'KPTF_FILENAME', basename( __FILE__ ) );

// Include our "work"
require dirname( __FILE__ ) . '/work/common.php';
