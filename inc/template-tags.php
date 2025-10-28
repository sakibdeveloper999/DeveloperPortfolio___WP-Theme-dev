<?php
/**
 * Custom template tags for DeveloperPortfolio
 *
 * @package DeveloperPortfolio
 */

if ( ! function_exists( 'developerportfolio_posted_on' ) ) {
    function developerportfolio_posted_on() {
        echo '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>';
    }
}
