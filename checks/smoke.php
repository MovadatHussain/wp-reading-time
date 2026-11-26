<?php
defined( 'WP_CLI' ) && WP_CLI || exit;
if ( ! ( pf_article_minutes( str_repeat( 'word ', 221 ) ) === 2 ) ) {
    WP_CLI::error( 'Unexpected plugin behaviour.' );
}
WP_CLI::success( 'Smoke check passed.' );
