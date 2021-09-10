/**
 * Twitter Instructions
 * Create Project, or utilize Standard App
 * 		If you selected Standard App, we can only use the API v1.1
 * Create App
 * 	Name It
 * 	Copy Bearer Token
 * 		Copy API Key, API Secret 
 * 	Keep App Settings as READ ONLY, with NO Authentication Settings set.
 * Click the new App
 * 	"Click Keys and Tokens"
 * 		Next to "Access Token and Secret", click "Generate"
 * 		Copy Access Token and Access Secret
 */
// API KEY: gUWZQs6uwyvgeUSEeuVK77jLw
// API SECRET: qAJSGLBFvSCFO0gXx88QZqOws3ypNF75dxD8ile2kughlW2WbK
// BEARER TOKEN: AAAAAAAAAAAAAAAAAAAAABjTSQEAAAAAcYfYXYNxPSO4z9kq4hZ1CX%2FFxFM%3De8eKnP2cb3ASjH2W1j5iRLIo3awuDoI3T7BWy1gb76cMxIJtdt
// ACCESS TOKEN: 1539345925-nzdNEduoBtz2CSKpEq4hhBb00tyPaUkwpkQTLoz
// ACCESS SECRET: nbIILwY2dKW95CHpYsRtO3QerXo6q1rb6cQ6uw4HUBehh
=== Plugin Name ===
Contributors: kevp75
Donate link: https://paypal.me/kevinpirnie
Tags: twitter, twitter feed, twitter feed puller
Requires at least: 5.5
Tested up to: 5.8.1
Requires PHP: 7.3
Stable tag: 2.0.01
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Twitter account feed puller shortcode and widget.

== Description ==

Creates a widget and shortcode for displaying a twitter timeline feed from a user utilizing the Twitter API.

== Installation ==
 
1. Download the plugin, unzip it, and upload to your sites `/wp-content/plugins/` directory
    1. You can also upload it directly to your Plugins admin
2. Activate the plugin through the 'Plugins' menu in WordPress

== Configure ==

Please see the documentation page once the plugin is installed and activated.

== Frequently Asked Questions ==
 
= Can I display a timeline from someone other than my account? =

Yes.  Please make sure you get their permission before doing so.

= Should I really use the cache? =

Of course.  Like any API, Twitter's API has a hard limit of 100,000 requests per day.  If you exceed this limit, the feed will error out and cause issues on your site.

I would recommend caching for at least 1 day... so 86400 seconds.

= Can I retweet, or share from here? =

No.  This is meant as a read-only display of a users timeline.  While all usage cases will vary, as an example, I use Twitter to post web hosting issues in my infrastructure, and then use this feed as a sort of "news reel".

== Screenshots ==
 
1. Settings
2. widget
3. shortcode
4. Generic Display

== Changelog ==

= 2.0.01 =
* Replace field framework
* Implement v2 api in addition to existing v1.1
* Implement additional CSS config for feed display, and modify shortcode accordingly
* Implement true uninstall
* Force minimum PHP 7.3
* Disable network activation

= 1.1.01 =
* First public release
