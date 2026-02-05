<?php
/**
 * Disable Block Editor
 *
 * @author   Benito Lopez <hello@lopezb.com>
 * @version  1.0.0
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Disable Block Editor.
 */
add_filter( 'use_block_editor_for_post', '__return_false' );

/**
 * Remove Block Editor styles.
 */
function tme_remove_block_editor_styles() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'core-block-supports' );
}
add_action( 'wp_enqueue_scripts', 'tme_remove_block_editor_styles', 200 );

/**
 * Remove Block Editor scripts.
 */
add_action( 'after_setup_theme', function() {
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
	remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles' );
}, 10 );
