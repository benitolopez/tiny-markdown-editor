<?php
/**
 * Markdown to HTML conversion on frontend output
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Convert markdown to HTML and sanitize
 *
 * @param string $content Post content
 * @return string Sanitized HTML
 */
function tme_markdown_to_html( $content ) {
	if ( empty( $content ) ) {
		return $content;
	}

	$parsedown = new Parsedown();
	$html = $parsedown->text( $content );

	// Sanitize with WordPress whitelist (strips scripts, event handlers, etc.)
	return wp_kses_post( $html );
}

// Hook at priority 9 (before wpautop at 10)
add_filter( 'the_content', 'tme_markdown_to_html', 9 );
add_filter( 'the_excerpt', 'tme_markdown_to_html', 9 );

// Remove wpautop - Parsedown handles paragraphs
remove_filter( 'the_content', 'wpautop' );
remove_filter( 'the_excerpt', 'wpautop' );
