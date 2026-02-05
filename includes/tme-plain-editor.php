<?php
/**
 * Plain Editor - Strip Classic Editor to Plain Textarea
 *
 * Removes TinyMCE (Visual mode), quicktags toolbar buttons (Text mode),
 * and editor tabs to leave a clean plain textarea for markdown editing.
 *
 * @package TinyMarkdownEditor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Disable TinyMCE completely (removes Visual tab too)
 */
add_filter( 'user_can_richedit', '__return_false', 50 );

/**
 * Remove all quicktags toolbar buttons
 */
add_filter( 'quicktags_settings', function( $qt_init, $editor_id ) {
	if ( 'content' === $editor_id ) {
		$qt_init['buttons'] = ' ';
	}
	return $qt_init;
}, 10, 2 );

/**
 * Belt-and-suspenders via wp_editor_settings
 * Secondary layer to ensure settings stick
 */
add_filter( 'wp_editor_settings', function( $settings, $editor_id ) {
	if ( 'content' === $editor_id ) {
		$settings['tinymce']   = false;
		$settings['quicktags'] = array( 'buttons' => ' ' );
		// Keep media_buttons enabled for image/video uploads
	}
	return $settings;
}, 10, 2 );

/**
 * CSS fallback to hide any remaining UI elements
 */
add_action( 'admin_head', function() {
	$screen = get_current_screen();
	if ( $screen && 'post' === $screen->base ) {
		?>
		<style>
			/* Hide editor tabs if they somehow appear */
			.wp-editor-tabs {
				display: none !important;
			}
			/* Hide quicktags toolbar if it somehow appears */
			#ed_toolbar,
			.quicktags-toolbar {
				display: none !important;
			}
		</style>
		<?php
	}
} );
