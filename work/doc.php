<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

?>
<style type="text/css">
    .cf-html__content ul {
        margin:5px 0 10px 25px;
        list-style:disc;
    }
</style>
<h1>Starting Off</h1>
<p>You will need to visit <a href="https://developer.twitter.com/en/portal/projects-and-apps" target="_blank">this site</a> to create the application for your feed.  You will need to use a v.1.1 application and grab some keys from it once created.</p>
<p>Once there create a new project and grab the Consumer Keys, and Access Tokes under Authentication Tokens.  Those will go in their respective fields in the settings.</p>

<h1>Settings</h1>
<p>These are the default settings for the feed puller.  Most are overridden by configured settings in the shortcode or widget</p>
<ul>
    <li>
        <strong>Consumer Key & Secret / Access Token & Key</strong>
        <p>These are the keys you grabbed from above.</p>
    </li>
        <strong>Caching</strong>
        <p>Sets how long in seconds that the feed should be cached before pulling a fresh version.  Set to 0 to disable it completely.</p>
    </li>
</ul>
<h1>Shortcode</h1>
<ul>
    <li>
        <code>[kp_twitter_feed howmany=2 account="" process_links="" show_avatar="" show_profile=""]</code>
        <p>Configuring the attributes here will override the default settings above.  Blank attributes will default back to the settings.</p>
        <p>To implement simply copy and paste the code line above, or click the Twitter icon in your editor.</p>
        <ul>
            <li>
                <code>howmany</code> - <strong>integer</strong>
                <p>How many tweets should we display by default?</p>
            </li>
            <li>
                <code>account</code> - <strong>string</strong>
                <p>Type in the exact Twitter account name the feed should default to when pulling in.  Please leave out the @</p>
            </li>
            <li>
                <code>process_links</code> - <strong>boolean</strong>
                <p>Setting this will process the tweet content and look for mentions and hash tags.  If they are found, they will be converted to twitter links specific to the type found.</p>
            </li>
            <li>
                <code>show_avatar</code> - <strong>boolean</strong>
                <p>Setting this will pull in the accounts Twitter avatar and display it in the rendered feed.</p>
            </li>
            <li>
                <code>show_profile</code> - <strong>boolean</strong>
                <p>Setting this will display the account name as a link to the Twitter profile.</p>
            </li>
        </ul>
    </li>
</ul>
<h1>Widget</h1>
<strong>NAME: </strong> Twitter Feed
<ul>
    <li>
        <strong>Title</strong>
        <p>This is the widget area title.</p>
    </li>
    <li>
        <code>Profile</code>
        <p>Type in the exact Twitter account name the feed should pull in.  Please leave out the @</p>
    </li>
    <li>
        <code>Number of Posts</code>
        <p>How many tweets should we display by default?</p>
    </li>
    <li>
        <code>Process Links</code>
        <p>Setting this will process the tweet content and look for mentions and hash tags.  If they are found, they will be converted to twitter links specific to the type found.</p>
    </li>
    <li>
        <code>Profile Link</code>
        <p>Setting this will display the account name as a link to the Twitter profile.</p>
    </li>
    <li>
        <code>Show Avatar</code>
        <p>Setting this will pull in the accounts Twitter avatar and display it in the rendered feed.</p>
    </li>
</ul>
<h1>Styling & Render Structure</h1>
<strong>Shortcode</strong>
<p>The following CSS classes are available for styling your feed from the shortcode</p>
<pre>
section.twitter-feed-block // tweet block wrapper
article.twitter-feed-item // tweet item wrapper
div.twitter-feed-header // tweet header wrapper
div.twitter-feed-avatar-wrapper // profile avatar wrapper
img.twitter-feed-avatar // profile avatar image
div.twitter-feed-profile-wrapper // profile link wrapper
h5.twitter-feed-profile > a // profile link
div.twitter-feed-content // tweet content
div.twitter-feed-content > a // tweet content links if configured to be processed
div.twitter-feed-footer // tweet footer wrapper
time.twitter-feed-footer-posted // tweet footer content
</pre>
<strong>Widget</strong>