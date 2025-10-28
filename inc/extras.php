<?php
/**
 * Custom functions that act independently of the theme templates.
 *
 * @package DeveloperPortfolio
 */

if ( ! function_exists( 'developerportfolio_excerpt_length' ) ) {
    function developerportfolio_excerpt_length( $length ) {
        return 18;
    }
    add_filter( 'excerpt_length', 'developerportfolio_excerpt_length', 999 );
}
