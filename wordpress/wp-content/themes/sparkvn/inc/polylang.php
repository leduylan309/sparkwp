<?php
/**
 * Polylang Free helpers — copy source title/content into new translations.
 *
 * Polylang Pro duplicates content natively; Free opens a blank editor.
 * Mirror the usual from_post → default_* filters so EN→VI (etc.) starts
 * with the same blocks to translate.
 *
 * @package Spark_VN
 */

/**
 * Resolve a readable source post from Polylang's translation request.
 *
 * @return WP_Post|null
 */
function sparkvn_pll_translation_source_post(): ?WP_Post {
	if ( empty( $_GET['from_post'] ) || empty( $_GET['new_lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return null;
	}

	$from_id = absint( $_GET['from_post'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! $from_id || ! current_user_can( 'edit_post', $from_id ) ) {
		return null;
	}

	$source = get_post( $from_id );
	if ( ! $source instanceof WP_Post ) {
		return null;
	}

	// Prefer Polylang's nonce-aware context when available.
	if ( function_exists( 'PLL' ) && isset( PLL()->links ) && is_object( PLL()->links ) && method_exists( PLL()->links, 'get_data_from_new_post_translation_request' ) ) {
		$ctx = PLL()->links->get_data_from_new_post_translation_request();
		if ( ! empty( $ctx['from_post'] ) && $ctx['from_post'] instanceof WP_Post ) {
			return $ctx['from_post'];
		}
	}

	return $source;
}

/**
 * @param string $content Default content.
 * @return string
 */
function sparkvn_pll_default_content( $content ) {
	$source = sparkvn_pll_translation_source_post();
	if ( $source ) {
		return (string) $source->post_content;
	}
	return $content;
}
add_filter( 'default_content', 'sparkvn_pll_default_content' );

/**
 * @param string $title Default title.
 * @return string
 */
function sparkvn_pll_default_title( $title ) {
	$source = sparkvn_pll_translation_source_post();
	if ( $source ) {
		return (string) $source->post_title;
	}
	return $title;
}
add_filter( 'default_title', 'sparkvn_pll_default_title' );

/**
 * @param string $excerpt Default excerpt.
 * @return string
 */
function sparkvn_pll_default_excerpt( $excerpt ) {
	$source = sparkvn_pll_translation_source_post();
	if ( $source ) {
		return (string) $source->post_excerpt;
	}
	return $excerpt;
}
add_filter( 'default_excerpt', 'sparkvn_pll_default_excerpt' );
