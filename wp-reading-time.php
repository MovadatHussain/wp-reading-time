<?php
/**
 * Plugin Name: Reading Time
 * Description: Show estimated reading time for a WordPress article.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
defined( 'ABSPATH' ) || exit;

function pf_article_minutes( $content ) {
    $plain = trim( wp_strip_all_tags( strip_shortcodes( $content ) ) );
    if ( '' === $plain ) {
        return 0;
    }
    return (int) ceil( count( preg_split( '/\s+/u', $plain ) ) / 220 );
}
add_shortcode( 'article_minutes', function () {
    $post = get_post();
    $minutes = $post ? pf_article_minutes( $post->post_content ) : 0;
    return sprintf( '%d min read', $minutes );
} );
