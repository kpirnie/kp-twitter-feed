tinymce.create( 'tinymce.plugins.kp_tf_sc', {
	init: function ( ed, url ) {
		ed.addButton( 'kp_tf_mce_drop', {
			text: false,
			icon: 'insert-tweet is-dashicon dashicons dashicons-twitter',
			onPostRender: function ( ) {
                jQuery( '.is-dashicon' ).css( {
					font: "normal 20px/1 dashicons"
				} );
            },
			onclick: function() {
					ed.insertContent( '[kp_twitter_feed howmany=2 account="" process_links="" show_avatar="" show_profile=""]' );
				}
		} );
	},
} );

// Register our TinyMCE plugin
// first parameter is the button ID1
// second parameter must match the first parameter of the tinymce.create() function above
tinymce.PluginManager.add( 'kp_tf_mce_button', tinymce.plugins.kp_tf_sc );
